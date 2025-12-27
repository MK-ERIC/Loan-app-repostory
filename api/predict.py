import pandas as pd
import joblib
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent
MODEL_DIR = BASE_DIR / "model"

model = joblib.load(MODEL_DIR / "model.pkl")
scaler = joblib.load(MODEL_DIR / "scaler.pkl")
label_encoders = joblib.load(MODEL_DIR / "label_encoders.pkl")
feature_names = joblib.load(MODEL_DIR / "feature_names.pkl")


def predict_loan_approval(
    annual_income,
    debt_to_income_ratio,
    credit_score,
    loan_amount,
    interest_rate,
    gender,
    marital_status,
    education_level,
    employment_status,
    loan_purpose,
    grade_subgrade
):

    test_data = pd.DataFrame({
        "annual_income": [annual_income],
        "debt_to_income_ratio": [debt_to_income_ratio],
        "credit_score": [credit_score],
        "loan_amount": [loan_amount],
        "interest_rate": [interest_rate],
        "gender": [gender],
        "marital_status": [marital_status],
        "education_level": [education_level],
        "employment_status": [employment_status],
        "loan_purpose": [loan_purpose],
        "grade_subgrade": [grade_subgrade]
    })

    categorical_features = [
        "gender", "marital_status", "education_level",
        "employment_status", "loan_purpose", "grade_subgrade"
    ]

    for col in categorical_features:
        le = label_encoders[col]
        value = test_data[col].values[0]

        if value in le.classes_:
            test_data[col] = le.transform([value])
        else:
            test_data[col] = le.transform([le.classes_[0]])

    test_data = test_data[feature_names]
    test_data_scaled = scaler.transform(test_data)

    prediction = model.predict(test_data_scaled)[0]
    proba = model.predict_proba(test_data_scaled)[0]

    return {
        "prediction": "APPROVED" if prediction == 1 else "REJECTED",
        "approval_probability": float(proba[1]),
        "rejection_probability": float(proba[0])
    }
