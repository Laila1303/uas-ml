from pathlib import Path
import joblib
import pandas as pd
from sklearn.compose import ColumnTransformer
from sklearn.ensemble import GradientBoostingRegressor
from sklearn.metrics import mean_absolute_error, r2_score
from sklearn.model_selection import train_test_split
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import OneHotEncoder

BASE_DIR = Path(__file__).resolve().parent
DATA_PATH = BASE_DIR / "Dataset_Harga_Tiket_Pesawat_300.xlsx"
MODEL_PATH = BASE_DIR / "model_tiket.joblib"

df = pd.read_excel(DATA_PATH)

kolom_kategori = [
    "Maskapai",
    "Rute",
    "Waktu_Keberangkatan",
    "Hari_Keberangkatan",
    "Transit",
    "Kelas",
]
kolom_numerik = ["Durasi_Jam", "Waktu_Pemesanan_Hari"]
X = df[kolom_kategori + kolom_numerik]
y = df["Harga_Tiket_Rp"]

X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.20, random_state=42
)

preprocessor = ColumnTransformer(
    transformers=[
        ("kategori", OneHotEncoder(handle_unknown="ignore"), kolom_kategori),
        ("numerik", "passthrough", kolom_numerik),
    ]
)

model = Pipeline(
    steps=[
        ("preprocessor", preprocessor),
        (
            "regressor",
            GradientBoostingRegressor(
                n_estimators=100,
                learning_rate=0.10,
                max_depth=3,
                min_samples_split=4,
                min_samples_leaf=2,
                subsample=0.9,
                random_state=42,
            ),
        ),
    ]
)

model.fit(X_train, y_train)
prediksi_uji = model.predict(X_test)
mae = float(mean_absolute_error(y_test, prediksi_uji))
r2 = float(r2_score(y_test, prediksi_uji))

joblib.dump({"model": model, "mae": mae, "r2": r2}, MODEL_PATH)

print("Model berhasil dilatih dan disimpan di:", MODEL_PATH)
print(f"Rata-rata Kesalahan Absolut (MAE) data uji : Rp {mae:,.0f}")
print(f"Nilai Koefisien Determinasi (R2) data uji  : {r2:.4f}")
