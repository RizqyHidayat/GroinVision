import json
import time
from pathlib import Path
import cv2
import numpy as np
import onnxruntime as ort


class GroinONNXDetector:
    def __init__(self, onnx_path: Path, meta_path: Path):
        if not onnx_path.is_file():
            raise FileNotFoundError(f"Model ONNX tidak ditemukan: {onnx_path}")

        meta = json.loads(meta_path.read_text(encoding="utf-8")) if meta_path.is_file() else {}
        self.class_names = meta.get("class_names", ["rusak", "tidak rusak"])
        self.imgsz = int(meta.get("imgsz", 512))
        self.default_conf = float(meta.get("default_conf_threshold", 0.25))
        self.default_iou = float(meta.get("default_iou_threshold", 0.45))

        self.session = ort.InferenceSession(str(onnx_path), providers=["CPUExecutionProvider"])
        self.input_name = self.session.get_inputs()[0].name

    def _letterbox(self, img_bgr: np.ndarray):
        h, w = img_bgr.shape[:2]
        scale = min(self.imgsz / w, self.imgsz / h)
        new_w, new_h = int(round(w * scale)), int(round(h * scale))
        resized = cv2.resize(img_bgr, (new_w, new_h), interpolation=cv2.INTER_LINEAR)

        dw, dh = (self.imgsz - new_w) / 2, (self.imgsz - new_h) / 2
        top, bottom = int(round(dh - 0.1)), int(round(dh + 0.1))
        left, right = int(round(dw - 0.1)), int(round(dw + 0.1))
        padded = cv2.copyMakeBorder(resized, top, bottom, left, right, cv2.BORDER_CONSTANT, value=(114, 114, 114))
        return padded, scale, left, top

    def predict(self, img_bgr: np.ndarray, conf_thres: float | None = None, iou_thres: float | None = None) -> dict:
        conf_t = self.default_conf if conf_thres is None else conf_thres
        iou_t = self.default_iou if iou_thres is None else iou_thres
        orig_h, orig_w = img_bgr.shape[:2]
        t0 = time.perf_counter()

        padded, scale, pad_x, pad_y = self._letterbox(img_bgr)
        blob = cv2.cvtColor(padded, cv2.COLOR_BGR2RGB).astype(np.float32) / 255.0
        blob = np.transpose(blob, (2, 0, 1))[np.newaxis, ...]

        raw = self.session.run(None, {self.input_name: blob})[0]
        preds = np.squeeze(raw, axis=0).T

        boxes_xywh = preds[:, :4]
        scores = preds[:, 4:]
        class_ids = np.argmax(scores, axis=1)
        confidences = np.max(scores, axis=1)

        mask = confidences >= conf_t
        boxes_xywh, class_ids, confidences = boxes_xywh[mask], class_ids[mask], confidences[mask]

        detections = []
        if len(boxes_xywh) > 0:
            nms_boxes, xyxy_orig = [], []
            for (cx, cy, bw, bh) in boxes_xywh:
                x1 = float(np.clip(((cx - bw / 2) - pad_x) / scale, 0, orig_w))
                y1 = float(np.clip(((cy - bh / 2) - pad_y) / scale, 0, orig_h))
                x2 = float(np.clip(((cx + bw / 2) - pad_x) / scale, 0, orig_w))
                y2 = float(np.clip(((cy + bh / 2) - pad_y) / scale, 0, orig_h))
                nms_boxes.append([x1, y1, max(0.0, x2 - x1), max(0.0, y2 - y1)])
                xyxy_orig.append([x1, y1, x2, y2])

            indices = cv2.dnn.NMSBoxes(nms_boxes, confidences.tolist(), conf_t, iou_t)
            if len(indices) > 0:
                for idx in np.array(indices).flatten():
                    cid = int(class_ids[idx])
                    detections.append({
                        "class_id": cid,
                        "class_name": self.class_names[cid],
                        "confidence": round(float(confidences[idx]), 4),
                        "xyxy": [round(v, 2) for v in xyxy_orig[idx]],
                    })

        damaged = sum(1 for d in detections if d["class_id"] == 0)
        intact = sum(1 for d in detections if d["class_id"] == 1)
        status = "PERLU PERBAIKAN" if damaged > 0 else ("BAIK" if intact > 0 else "TIDAK TERDETEKSI")

        return {
            "width": orig_w,
            "height": orig_h,
            "inference_ms": round((time.perf_counter() - t0) * 1000, 2),
            "summary": {
                "total_detections": len(detections),
                "rusak": damaged,
                "tidak_rusak": intact,
                "status": status,
            },
            "detections": detections,
        }