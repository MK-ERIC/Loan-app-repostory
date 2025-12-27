import requests
import json

url = "http://127.0.0.1:5000/predict"

rejected_data = {
    "full_name": "ERIC",          
    "annual_income": 12000,             
    "debt_to_income_ratio": 0.75,        
    "credit_score": 480,                 
    "loan_amount": 25000,                
    "interest_rate": 22.5,              
    "gender": "Male",
    "marital_status": "Single",
    "education_level": "High School",
    "employment_status": "Unemployed",
    "loan_purpose": "Personal",
    "grade_subgrade": "E5"
}

response = requests.post(
    url,
    data=json.dumps(rejected_data),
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
    data["full_name"] = rejected_data["full_name"]
    print("Response:")
    print(json.dumps(data, indent=4))
except Exception as e:
    print("Error parsing response:", e)
    print(response.text)
