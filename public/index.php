<!DOCTYPE html>
<html>
<head>
    <title>Loan Application</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #667eea, #764ba2);
            min-height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: 50px auto;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Loan Application Form</h2>
    <form action="result.php" method="post" class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Annual Income ($)</label>
            <input type="number" name="annual_income" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Debt-to-Income Ratio</label>
            <input type="number" step="0.01" name="debt_to_income_ratio" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Credit Score</label>
            <input type="number" name="credit_score" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Loan Amount ($)</label>
            <input type="number" name="loan_amount" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Interest Rate (%)</label>
            <input type="number" step="0.1" name="interest_rate" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Marital Status</label>
            <select name="marital_status" class="form-select">
                <option>Single</option>
                <option>Married</option>
                <option>Divorced</option>
                <option>Widowed</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Education Level</label>
            <select name="education_level" class="form-select">
                <option>High School</option>
                <option>Bachelor</option>
                <option>Master</option>
                <option>PhD</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Employment Status</label>
            <select name="employment_status" class="form-select">
                <option>Employed</option>
                <option>Self-Employed</option>
                <option>Unemployed</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Loan Purpose</label>
            <select name="loan_purpose" class="form-select">
                <option>Personal</option>
                <option>Education</option>
                <option>Home</option>
                <option>Auto</option>
                <option>Business</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Grade Subgrade</label>
            <input type="text" name="grade_subgrade" class="form-control" placeholder="A1, B2, C1..." required>
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary w-100">Predict Loan</button>
        </div>

    </form>
</div>

</body>
</html>
<!-- working -->