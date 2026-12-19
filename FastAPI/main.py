from contextlib import asynccontextmanager
from pathlib import Path
import cv2
import numpy as np
from fastapi import FastAPI, File, HTTPException, Query, Request, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from detector import GroinONNXDetector

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "models" / "groin_yolo11s.onnx"
META_PATH = BASE_DIR / "models" / "model_meta.json"
MAX_BYTES = 12 * 1024 * 1024  # 12 MB


@asynccontextmanager
async def lifespan(app: FastAPI):
    app.state.detector = GroinONNXDetector(MODEL_PATH, META_PATH)
    yield
    del app.state.detector


app = FastAPI(title="Groin AI Service (YOLOv11 ONNX)", version="1.0.0", lifespan=lifespan)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["http://127.0.0.1:8000", "http://localhost:8000"],
    allow_methods=["*"],
    allow_headers=["*"],
)


@app.get("/api/health")
def health(request: Request):
    return {"status": "ok", "ready": hasattr(request.app.state, "detector"), "model": MODEL_PATH.name}


@app.post("/api/predict")
async def predict(
    request: Request,
    image: UploadFile = File(...),
    conf: float = Query(0.25, ge=0.05, le=0.95),
):
    raw = await image.read(MAX_BYTES + 1)
    if not raw:
        raise HTTPException(status_code=400, detail="File gambar kosong.")
    if len(raw) > MAX_BYTES:
        raise HTTPException(status_code=413, detail="Ukuran maksimal gambar adalah 12 MB.")

    np_arr = np.frombuffer(raw, np.uint8)
    img_bgr = cv2.imdecode(np_arr, cv2.IMREAD_COLOR)
    if img_bgr is None:
        raise HTTPException(status_code=400, detail="Format file tidak valid sebagai gambar.")

    return request.app.state.detector.predict(img_bgr, conf_thres=conf)