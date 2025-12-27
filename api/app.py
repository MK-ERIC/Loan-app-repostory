from flask import Flask, request, jsonify
from predict import predict_loan_approval

app = Flask(__name__)

@app.route("/predict", methods=["POST"])
def predict():
    try:
        data = request.get_json()

        result = predict_loan_approval(
            annual_income=float(data["annual_income"]),
            debt_to_income_ratio=float(data["debt_to_income_ratio"]),
            credit_score=int(data["credit_score"]),
            loan_amount=float(data["loan_amount"]),
            interest_rate=float(data["interest_rate"]),
            gender=data["gender"],
            marital_status=data["marital_status"],
            education_level=data["education_level"],
            employment_status=data["employment_status"],
            loan_purpose=data["loan_purpose"],
            grade_subgrade=data["grade_subgrade"]
        )

        return jsonify(result)

    except Exception as e:
        return jsonify({"error": str(e)}), 500


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
    
    # working
    # working with db
