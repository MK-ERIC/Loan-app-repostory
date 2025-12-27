<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db_connection.php"; // Make sure this path is correct

// Protect dashboard: only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loan Prediction Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* --- Full CSS --- */
*{box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;margin:0;padding:0;}
body{background:#f4f6fb;}
.dashboard{padding:20px;min-height:100vh;}
.header{background:#fff;padding:20px;border-radius:12px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 5px 15px rgba(0,0,0,.1);}
.logo{display:flex;align-items:center;gap:10px;}
.logo i{font-size:28px;color:#0277bd;}
.user-info{display:flex;align-items:center;gap:15px;}
.avatar{width:45px;height:45px;border-radius:50%;background:#0277bd;color:#fff;display:flex;align-items:center;justify-content:center;}
.logout-btn{background:#e53935;color:#fff;border:none;padding:10px 18px;border-radius:8px;cursor:pointer;}
.logout-btn:hover{background:#c62828;}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin:25px 0;}
.stat-card{background:#fff;padding:20px;border-radius:12px;display:flex;gap:15px;align-items:center;box-shadow:0 5px 15px rgba(0,0,0,.1);}
.stat-icon{width:55px;height:55px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:22px;}
.blue{background:#0288d1;}
.purple{background:#9c27b0;}
.content{background:#fff;padding:25px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,.1);}
.actions{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin:20px 0;}
.action-btn{padding:20px;background:linear-gradient(135deg,#0288d1,#01579b);color:#fff;border:none;border-radius:12px;cursor:pointer;font-size:16px;font-weight:bold;}
.action-btn:hover{transform:translateY(-3px);}
.form-section{display:none;margin-top:30px;}
.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:15px;}
.input-group{position:relative;}
.input-group label{display:block;font-size:14px;margin-bottom:5px;}
.input-group input,.input-group select{width:100%;padding:12px 12px 12px 40px;border-radius:8px;border:1px solid #ccc;}
.submit-btn{margin-top:20px;width:100%;padding:15px;background:#0288d1;color:#fff;border:none;border-radius:10px;font-size:18px;cursor:pointer;}
.submit-btn:hover{background:#01579b;}
.result-box{display:none;margin-top:20px;background:#e1f5fe;padding:25px;border-radius:12px;box-shadow:0 0 20px rgba(2,120,189,0.5);}
.result-box h3{color:#0277bd;margin-bottom:15px;}
.result-box p{margin:5px 0;font-size:16px;}
.status-approved, .status-rejected{font-weight:bold;font-size:20px;display:flex;align-items:center;gap:10px;animation: popIn 0.8s ease;}
.status-approved i{color:#28a745; animation: pulse 1.5s infinite;}
.status-rejected i{color:#dc3545; animation: pulse 1.5s infinite;}
.payment-will{color:#28a745;font-weight:bold;}
.payment-may{color:#ff9800;font-weight:bold;}
.payment-no{color:#dc3545;font-weight:bold;}
@keyframes popIn{0% { transform: scale(0.3); opacity: 0; }50% { transform: scale(1.1); opacity: 1; }70% { transform: scale(0.95); }100% { transform: scale(1); }}
@keyframes pulse{0% { transform: scale(1); }50% { transform: scale(1.3); }100% { transform: scale(1); }}
.next-steps{margin-top:15px;padding:15px;background:#fff3e0;border-radius:8px;}
.next-steps ul{padding-left:20px;}
.next-steps li{margin-bottom:6px;}
.probabilities{margin-top:12px;font-weight:bold;}
.progress-container{background:#ddd;border-radius:12px;height:25px;margin-bottom:10px;overflow:hidden;}
.progress-bar{height:100%;line-height:25px;color:#fff;text-align:center;font-weight:bold;width:0;}
.bg-success{background:#28a745;transition: width 1.5s ease;}
.bg-danger{background:#dc3545;transition: width 1.5s ease;}
.batch-result{margin-top:15px;background:#fff3e0;padding:15px;border-radius:8px;overflow-x:auto;}
.batch-result table, .recent-predictions table{width:100%;border-collapse:collapse;}
.batch-result th, .batch-result td, .recent-predictions th, .recent-predictions td{border:1px solid #ccc;padding:8px;text-align:center;}
.batch-result th, .recent-predictions th{background:#0288d1;color:#fff;}
.recent-predictions{margin-top:15px;background:#fff3e0;padding:15px;border-radius:8px;overflow-x:auto; display:none;}
</style>
</head>
<body>
<div class="dashboard">

<!-- HEADER -->
<div class="header">
    <div class="logo"><i class="fas fa-chart-line"></i><h2>Loan Prediction Dashboard</h2></div>
    <div class="user-info">
        <div class="avatar"><i class="fas fa-user"></i></div>
        <strong><?php echo $_SESSION["fullname"] ?? "User"; ?></strong>
        <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>
</div>

<!-- STATS -->
<div class="stats">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-database"></i></div>
        <div><h2 id="totalPredictions">0</h2><p>Total Predictions</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-check-circle"></i></div>
        <div><h2 id="approvalRate">0%</h2><p>Approval Rate</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-times-circle"></i></div>
        <div><h2 id="rejectionRate">0%</h2><p>Rejection Rate</p></div>
    </div>
</div>

<div class="content">
<h3>Quick Actions</h3>
<div class="actions">
    <button class="action-btn" onclick="showSingle()">Single Loan</button>
    <button class="action-btn" onclick="showBatch()">Batch File</button>
    <button class="action-btn" id="showRecentBtnQuick">View Recent Predictions</button>
</div>

<!-- SINGLE LOAN FORM -->
<div class="form-section" id="singleForm">
<h3>Single Loan Application</h3>
<form id="singleLoanForm" class="form-grid">
    <div class="input-group"><label>Full Name</label><input type="text" name="full_name" required></div>
    <div class="input-group"><label>Annual Income (RWF)</label><input type="number" name="annual_income" required></div>
    <div class="input-group"><label>Debt-to-Income Ratio</label><input type="number" step="0.01" name="debt_to_income_ratio" required></div>
    <div class="input-group"><label>Credit Score</label><input type="number" name="credit_score" required></div>
    <div class="input-group"><label>Loan Amount (RWF)</label><input type="number" name="loan_amount" required></div>
    <div class="input-group"><label>Interest Rate (%)</label><input type="number" step="0.1" name="interest_rate" required></div>
    <div class="input-group"><label>Gender</label><select name="gender"><option>Male</option><option>Female</option><option>Other</option></select></div>
    <div class="input-group"><label>Marital Status</label><select name="marital_status"><option>Single</option><option>Married</option><option>Divorced</option><option>Widowed</option></select></div>
    <div class="input-group"><label>Education Level</label>
    <select name="education_level">
        <option>High School</option><option>Bachelor</option><option>Master</option><option>PhD</option></select></div>
   
    <div class="input-group"><label>Employment Status</label>
    <select name="employment_status">
        <option>Employed</option>
        <option>Self-Employed</option>
        <option>Unemployed</option>
        <option>Retired</option>
        <option>Part-time</option>
    </select>
</div>
    <div class="input-group"><label>Loan Purpose</label>
    <select name="loan_purpose">
        <option>Personal</option>
        <option>Education</option>
        <option>Home</option>
        <option>Debt consolidation</option>
        <option>Business</option>
        <option>other</option>
        <option>Car</option>
        <option>Vacation</option>
        <option>Medical</option>
        <option>other</option>
        <option>other</option>
    </select></div>
    <div class="input-group"><label>Grade Subgrade</label>
    <select name="grade_subgrade">
        <option>A1</option>
        <option>A2</option>
        <option>A3</option>
        <option>A4</option>
        <option>A5</option>
        <option>B1</option>
        <option>B2</option>
        <option>B3</option>
        <option>B4</option>
        <option>B5</option>
        <option>C1</option>
        <option>C2</option>
        <option>C3</option>
        <option>C4</option>
        <option>C5</option>
        <option>D1</option>
        <option>D2</option>
        <option>D3</option>
        <option>D4</option>
        <option>D5</option>
        <option>E1</option>
        <option>E2</option>
        <option>E3</option>
        <option>E4</option>
        <option>E5</option>
        <option>F1</option>
        <option>F2</option>
        <option>F3</option>
        <option>F4</option>
        <option>F5</option>
    </select></div>
    <div class="input-group"><button type="submit" class="submit-btn">Get Prediction</button></div>
</form>
<div class="result-box" id="predictionResult"></div>
</div>

<!-- BATCH LOAN FORM -->
<div class="form-section" id="batchForm">
<h3>Batch Loan Application</h3>
<form id="batchLoanForm" class="form-grid" enctype="multipart/form-data">
    <div class="input-group"><label>Upload CSV File</label><input type="file" name="csv_file" accept=".csv" required></div>
    <div class="input-group" style="display:flex; gap:10px;">
        <button type="submit" class="submit-btn">Upload & Predict</button>
        <button type="button" class="submit-btn" onclick="downloadSampleCSV()">Download Sample CSV</button>
    </div>
</form>
<div class="batch-result" id="batchResult"></div>
</div>


<!-- RECENT PREDICTIONS -->
<div class="recent-predictions" id="recentPredictions"></div>

<script>
    // Download Sample CSV with six rows
function downloadSampleCSV() {
    const data = [
        {full_name:"AIME PROVIDENCE",annual_income:80000,debt_to_income_ratio:0.25,credit_score:750,loan_amount:15000,interest_rate:7.5,gender:"Male",marital_status:"AKIMANA ALINE",education_level:"Bachelor",employment_status:"Employed",loan_purpose:"Personal",grade_subgrade:"A3"},
        {full_name:"KALISA AUGUST",annual_income:50000,debt_to_income_ratio:0.35,credit_score:680,loan_amount:20000,interest_rate:10,gender:"Female",marital_status:"Married",education_level:"Master",employment_status:"Self-Employed",loan_purpose:"Business",grade_subgrade:"B2"},
        {full_name:"FIKIRI",annual_income:25000,debt_to_income_ratio:0.8,credit_score:450,loan_amount:50000,interest_rate:18,gender:"Male",marital_status:"Single",education_level:"High School",employment_status:"Unemployed",loan_purpose:"Personal",grade_subgrade:"E5"},
        {full_name:"MUSABE OLIVIER",annual_income:60000,debt_to_income_ratio:0.4,credit_score:650,loan_amount:25000,interest_rate:11,gender:"Female",marital_status:"Single",education_level:"Bachelor",employment_status:"Employed",loan_purpose:"Education",grade_subgrade:"C3"},
        {full_name:"ANGE MARIE",annual_income:90000,debt_to_income_ratio:0.2,credit_score:780,loan_amount:30000,interest_rate:6.5,gender:"Male",marital_status:"Married",education_level:"Master",employment_status:"Employed",loan_purpose:"Home",grade_subgrade:"A2"},
        {full_name:"DORINE",annual_income:40000,debt_to_income_ratio:0.5,credit_score:620,loan_amount:15000,interest_rate:12,gender:"Female",marital_status:"Divorced",education_level:"Bachelor",employment_status:"Self-Employed",loan_purpose:"Personal",grade_subgrade:"D1"}
    ];
    const header = Object.keys(data[0]).join(",");
    const rows = data.map(obj => Object.values(obj).join(","));
    const csvContent = [header,...rows].join("\n");
    const blob = new Blob([csvContent], {type:"text/csv;charset=utf-8;"});
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "sample_loans.csv";
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// --- JS Functions ---
const singleForm = document.getElementById("singleForm");
const batchForm = document.getElementById("batchForm");
const recentDiv = document.getElementById("recentPredictions");

function showSingle(){ singleForm.style.display="block"; batchForm.style.display="none"; }
function showBatch(){ batchForm.style.display="block"; singleForm.style.display="none"; }

// Toggle recent predictions from quick actions button
document.getElementById("showRecentBtnQuick").addEventListener("click", ()=>{
    if(recentDiv.style.display==="none" || recentDiv.style.display===""){
        recentDiv.style.display="block";
        fetchRecentPredictions();
    } else{
        recentDiv.style.display="none";
    }
});

// SINGLE LOAN AJAX
document.getElementById("singleLoanForm").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('result.php',{method:'POST',body:formData})
    .then(res => res.json())
    .then(data=>{
        const resultDiv = document.getElementById("predictionResult");
        if(data.error){
            resultDiv.innerHTML = `<p style="color:red">${data.error}</p>`; 
            resultDiv.style.display="block"; 
            return; 
        }

        let paymentAbility="", paymentClass="";
        if(data.prediction==="APPROVED"){
            if(data.confidence>=70){ paymentAbility="Will be able to pay"; paymentClass="payment-will"; }
            else{ paymentAbility="May struggle to pay"; paymentClass="payment-may"; }
        } else { paymentAbility="Not allowed / Not likely to pay"; paymentClass="payment-no"; }

        let nextSteps='';
        if(data.prediction=="APPROVED"){
            nextSteps=`<ul><li>Review terms</li><li>Complete application</li><li>Submit documents</li><li>Visit branch</li></ul>`;
        } else { nextSteps=`<ul><li>Check credit</li><li>Improve documents</li><li>Reapply after 3 months</li></ul>`; }

        const icon = data.prediction=="APPROVED"?'<i class="fas fa-check-circle"></i>':'<i class="fas fa-times-circle"></i>';

        // Progress Bars for single loan
        resultDiv.innerHTML = `
        <h3>PREDICTION RESULT FOR: ${data.full_name}</h3>
        <p><strong>STATUS:</strong> ${icon} ${data.prediction}</p>
        <p class="${paymentClass}"><strong>PAYMENT ABILITY:</strong> ${paymentAbility}</p>
        <div class="next-steps"><strong>Next Steps:</strong>${nextSteps}</div>
        <div class="probabilities">
            <div>APPROVAL PROBABILITY: ${data.confidence.toFixed(2)}%</div>
            <div class="progress-container"><div class="progress-bar bg-success" data-width="${data.confidence.toFixed(2)}%"></div></div>
            <div>REJECTION PROBABILITY: ${(100-data.confidence).toFixed(2)}%</div>
            <div class="progress-container"><div class="progress-bar bg-danger" data-width="${(100-data.confidence).toFixed(2)}%"></div></div>
        </div>
        `;
        resultDiv.style.display="block";

        // Animate progress bars
        const bars = resultDiv.querySelectorAll(".progress-bar");
        bars.forEach(bar=>{
            const width = bar.getAttribute("data-width");
            setTimeout(()=>{ bar.style.width = width; }, 100);
        });

        fetchRecentPredictions();
        fetchStats();
    })
    .catch(err=>{
        const resultDiv = document.getElementById("predictionResult");
        resultDiv.innerHTML=`<p style="color:red">Error processing prediction.</p>`; 
        resultDiv.style.display="block"; 
    });
});

// BATCH LOAN AJAX
document.getElementById("batchLoanForm").addEventListener("submit", function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('batch_predict.php',{method:'POST',body:formData})
    .then(res => res.json())
    .then(data=>{
        const batchDiv = document.getElementById("batchResult");
        if(data.error){ batchDiv.innerHTML=`<p style="color:red">${data.error}</p>`; batchDiv.style.display="block"; return; }
        if(!data.data || data.data.length===0){ batchDiv.innerHTML=`<p>No valid predictions</p>`; batchDiv.style.display="block"; return; }

        let table=`<table><tr>
        <th>Full Name</th><th>Loan Amount</th><th>Annual Income</th><th>Credit Score</th>
        <th>Prediction</th><th>Confidence</th><th>Rejection</th><th>Payment Ability</th></tr>`;

        data.data.forEach(row=>{
            let ability="", cls="";
            if(row.Prediction==="APPROVED"){ if(row.Confidence>=70){ ability="Will be able to pay"; cls="payment-will"; } else { ability="May struggle to pay"; cls="payment-may"; } }
            else{ ability="Not allowed / Not likely to pay"; cls="payment-no"; }
            table+=`<tr>
            <td>${row.full_name}</td>
            <td>${Number(row.loan_amount).toLocaleString()} RWF</td>
            <td>${Number(row.annual_income).toLocaleString()} RWF</td>
            <td>${row.credit_score}</td>
            <td>${row.Prediction}</td>
            <td>${row.Confidence}%</td>
            <td>${row.Rejection}%</td>
            <td class="${cls}">${ability}</td>
            </tr>`;
        });
        table+="</table>";
        batchDiv.innerHTML=table; batchDiv.style.display="block";
        fetchRecentPredictions();
        fetchStats();
    });
});

// Fetch recent predictions
function fetchRecentPredictions(){
    fetch('recent_predictions.php')
    .then(res=>res.text())
    .then(html=>{ recentDiv.innerHTML=html; });
}

// Fetch stats
function fetchStats(){
    fetch('stats.php')
    .then(res=>res.json())
    .then(data=>{
        document.getElementById("totalPredictions").textContent=data.totalPredictions;
        document.getElementById("approvalRate").textContent=data.approvalRate+"%";
        document.getElementById("rejectionRate").textContent=data.rejectionRate+"%";
    });
}

// Auto-refresh every 10 seconds
setInterval(()=>{
    if(recentDiv.style.display==="block"){ fetchRecentPredictions(); }
    fetchStats();
},10000);

// Initial fetch
fetchStats();
</script>
</div>
</body>
</html>
<!-- ok ok -->