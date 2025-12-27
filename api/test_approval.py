import requests
import json

url = "http://127.0.0.1:5000/predict"

approved_data = {
    "full_name": "MUKESHA",             
    "annual_income": 80000,              
    "debt_to_income_ratio": 0.15,       
    "credit_score": 750,               
    "loan_amount": 20000,              
    "interest_rate": 10.5,           
    "gender": "Female",
    "marital_status": "Married",
    "education_level": "Bachelor",
    "employment_status": "Employed",
    "loan_purpose": "Home",
    "grade_subgrade": "A3"
}

response = requests.post(
    url,
    data=json.dumps(approved_data),
    headers={"Content-Type": "application/json"}
)

print("Status Code:", response.status_code)

try:
    data = response.json()
    # Convert probabilities to percentages
    if "approval_probability" in data and "rejection_probability" in data:
        data["approval_probability"] = f"{data['approval_probability']*100:.2f}%"
        data["rejection_probability"] = f"{data['rejection_probability']*100:.2f}%"
    # Add the full name in the response
    data["full_name"] = approved_data["full_name"]
    print("Response:")
    print(json.dumps(data, indent=4))
except Exception as e:
    print("Error parsing response:", e)
    print(response.text)
