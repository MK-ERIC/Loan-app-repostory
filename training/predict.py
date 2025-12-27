import pandas as pd
import joblib
import numpy as np

# ==============================
# 1. LOAD SAVED MODEL & ARTIFACTS
# ==============================
model = joblib.load("models/model.pkl")
scaler = joblib.load("models/scaler.pkl")
label_encoders = joblib.load("models/label_encoders.pkl")
feature_names = joblib.load("models/feature_names.pkl")

# ==============================
# 2. FUNCTION TO CREATE TEST SAMPLE
# ==============================
def create_test_sample(input_dict):
    """
    Create a DataFrame with correct features.
    Missing numeric features are filled with 0.
    Missing categorical features are filled with the first class from the label encoder.
    """
    test_data = input_dict.copy()
    
    for col in feature_names:
        if col not in test_data:
            if col in label_encoders:
                # Fill missing categorical feature with first known class
                test_data[col] = label_encoders[col].classes_[0]
            else:
                # Fill missing numeric feature with 0
                test_data[col] = 0
    
    test_df = pd.DataFrame([test_data])[feature_names]
    
    # Encode categorical features safely
    for col, le in label_encoders.items():
        if col in test_df.columns:
            # Replace unseen categories with first class
            test_df[col] = test_df[col].apply(lambda x: x if x in le.classes_ else le.classes_[0])
            test_df[col] = le.transform(test_df[col])
    
    return test_df

# ==============================
# 3. FUNCTION TO PREDICT
# ==============================
def predict_applicant(input_dict):
    """
    input_dict: dictionary containing all features
    """
    # Create properly structured test DataFrame
    test_df = create_test_sample(input_dict)
    
    # Scale numeric features
    test_scaled = scaler.transform(test_df)
    
    # Make prediction
    pred_class = model.predict(test_scaled)[0]
    probability = model.predict_proba(test_scaled)[0][1]
    
    # Convert to human-readable
    result = "APPROVED " if pred_class == 1 else "REJECTED "
    
    return result, probability

# ==============================
# 4. EXAMPLE USAGE
# ==============================
if __name__ == "__main__":
    test_applicants = [
        # Approved applicant
        {
            'annual_income': 80000,
            'debt_to_income_ratio': 0.25,
            'credit_score': 750,
            'loan_amount': 15000,
            'interest_rate': 7.5,
            'gender': 'Male',
            'marital_status': 'Single',
            'education_level': 'Bachelors',
            'employment_status': 'Employed',
            'loan_purpose': 'Home',
            'grade_subgrade': 'B2'
        },
        # Rejected applicant
        {
            'annual_income': 25000,
            'debt_to_income_ratio': 0.85,
            'credit_score': 450,
            'loan_amount': 50000,
            'interest_rate': 18.0,
            'gender': 'Female',
            'marital_status': 'Married',
            'education_level': 'High School',
            'employment_status': 'Part-time',
            'loan_purpose': 'Car',
            'grade_subgrade': 'D5'
        },
      
    ]
    
    for applicant in test_applicants:
        print("\n" + "="*60)
        print(f" Applicant Features:")
        for k, v in applicant.items():
            print(f"   {k}: {v}")
        
        result, confidence = predict_applicant(applicant)
        print(f"\n Prediction: {result}")
        print(f" Confidence: {confidence:.2%}")
