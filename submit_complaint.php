<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Submit Complaint | CivicAI</title>

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

.result-box{
display:none;
margin-top:25px;
padding:20px;
background:#fff;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.result-box h3{
color:#198754;
margin-bottom:15px;
}

.result-box p{
margin:8px 0;
line-height:1.6;
}

.loading{
display:none;
text-align:center;
padding:25px;
}

.loading i{
font-size:45px;
color:#0d6efd;
animation:spin 1s linear infinite;
}

.loading p{
margin-top:15px;
font-size:18px;
font-weight:bold;
}

@keyframes spin{

100%{
transform:rotate(360deg);
}

}

</style>

</head>

<body>

<div class="dashboard">

<?php include "includes/sidebar.php"; ?>

<div class="main-content">

<div class="topbar">

<h2>

<i class="fa-solid fa-circle-exclamation"></i>

Submit New Complaint

</h2>

</div>

<form
id="complaintForm"
class="complaint-form"
enctype="multipart/form-data">

<label>Complaint Title</label>

<input
type="text"
name="title"
placeholder="Enter Complaint Title"
required>

<label>Description</label>

<textarea
name="description"
rows="6"
placeholder="Describe the issue clearly..."
required></textarea>

<label>Location</label>

<input
type="text"
name="location"
placeholder="Enter Complaint Location"
required>

<input
type="hidden"
name="latitude"
id="latitude">

<input
type="hidden"
name="longitude"
id="longitude">

<label>Upload Image</label>

<input
type="file"
name="image"
accept=".jpg,.jpeg,.png,.webp">

<button
type="submit"
id="submitBtn"
class="submit-btn">

<i class="fa-solid fa-paper-plane"></i>

Submit Complaint

</button>

</form>

<div
class="loading"
id="loading">

<i class="fa-solid fa-spinner"></i>

<p>

AI is analysing your complaint...

</p>

</div>

<div
id="result"
class="result-box">

</div>

</div>

</div>
<script>

// ==========================
// Get User GPS Location
// ==========================
if (navigator.geolocation) {

    navigator.geolocation.getCurrentPosition(

        function(position){

            document.getElementById("latitude").value =
            position.coords.latitude;

            document.getElementById("longitude").value =
            position.coords.longitude;

        },

        function(){

            console.log("Location permission denied.");

        }

    );

}

// ==========================
// Submit Complaint
// ==========================
document.getElementById("complaintForm")
.addEventListener("submit",function(e){

    e.preventDefault();

    let formData = new FormData(this);

    document.getElementById("loading").style.display="block";

    document.getElementById("result").style.display="none";

    document.getElementById("submitBtn").disabled=true;

    document.getElementById("submitBtn").innerHTML=
    '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

    fetch("ai/process_complaint.php",{

        method:"POST",

        body:formData

    })

    .then(async(response)=>{

        const text = await response.text();

        console.log("SERVER RESPONSE");

        console.log(text);

        try{

            return JSON.parse(text);

        }

        catch(e){

            throw new Error(text);

        }

    })

    .then(data=>{

        document.getElementById("loading").style.display="none";

        document.getElementById("submitBtn").disabled=false;

        document.getElementById("submitBtn").innerHTML=
        '<i class="fa-solid fa-paper-plane"></i> Submit Complaint';

        if(data.status=="success"){

            document.getElementById("result").style.display="block";

            document.getElementById("result").innerHTML=`

            <h3>

            <i class="fa-solid fa-circle-check"></i>

            Complaint Submitted Successfully

            </h3>

            <p><b>Complaint ID:</b> ${data.data.complaint_id}</p>

            <p><b>Category:</b> ${data.data.category}</p>

            <p><b>Severity:</b> ${data.data.severity}</p>

            <p><b>Department:</b> ${data.data.department}</p>

            <p><b>Confidence:</b> ${data.data.confidence}%</p>

            <p><b>Processing Time:</b> ${data.data.processing_time} sec</p>

            <p><b>Status:</b> ${data.data.status}</p>

            <hr>

            <h4>AI Report</h4>

            <p>${data.data.ai_report}</p>

            `;

            document.getElementById("complaintForm").reset();

            window.scrollTo({

                top:document.body.scrollHeight,

                behavior:"smooth"

            });

        }

        else{

            alert(data.message);

        }

    })

    .catch(error=>{

        console.error(error);

        document.getElementById("loading").style.display="none";

        document.getElementById("submitBtn").disabled=false;

        document.getElementById("submitBtn").innerHTML=
        '<i class="fa-solid fa-paper-plane"></i> Submit Complaint';

        alert(error.message);

    });

});

</script>
</body>

</html>