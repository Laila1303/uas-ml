import json
import sys
from pathlib import Path
import joblib
import pandas as pd

BASE_DIR = Path(__file__).resolve().parent
MODEL_PATH = BASE_DIR / "model_tiket.joblib"

if len(sys.argv) < 2:
    print(json.dumps({"error": "Data input tidak ditemukan."}))
    sys.exit(1)

try:
    payload = json.loads(sys.argv[1])
    bundle = joblib.load(MODEL_PATH)
    model = bundle["model"]
    mae = bundle["mae"]
    r2 = bundle["r2"]

    data_input = pd.DataFrame([{
        "Maskapai": payload["maskapai"],
        "Rute": payload["rute"],
        "Waktu_Keberangkatan": payload["waktu_keberangkatan"],
        "Hari_Keberangkatan": payload["hari_keberangkatan"],
        "Transit": payload["transit"],
        "Kelas": payload["kelas"],
        "Durasi_Jam": float(payload["durasi_jam"]),
        "Waktu_Pemesanan_Hari": int(payload["waktu_pemesanan_hari"]),
    }])

    harga = float(model.predict(data_input)[0])
    harga_bulat = round(harga / 1000) * 1000

    print(json.dumps({
        "harga": harga_bulat,
        "batas_bawah": max(0, round((harga - mae) / 1000) * 1000),
        "batas_atas": round((harga + mae) / 1000) * 1000,
        "mae": round(mae),
        "r2": round(r2, 4),
    }))
except Exception as exc:
    print(json.dumps({"error": str(exc)}))
    sys.exit(1)
