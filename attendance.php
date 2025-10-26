<?php
session_start();
    if(isset($_SESSION["current_user"]))
        {
          $facid=$_SESSION["current_user"];
        }
    else{
        header("location:"."/attendanceapp/login.php");
        die();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/attendance.css">
    <title>Document</title>
</head>
<body>
    <!--<h1>Hello</h1>     
    <button id="btnLogout">LOGOUT</button>-->
     <div class="page">
        <div class="header-area">
            <div class="logo-area"> <h2 class="logo">ATTENDANCE APP</h2></div>
            <div class="logout-area"><button class="btnlogout" id="btnLogout">LOGOUT</button></div>
        </div>
        <div class="session-area">
              <div class="label-area"><label>SESSION</label></div>
              <div class="dropdown-area">
                <select class="ddlclass" id="ddlclass">
                   <option>SELECT ONE</option>
                    <option>SEMISTER I</option>
                    <option>SEMISTER II</option>
                </select>
              </div>
        </div>

        <div class="classlist-area" id="classlistarea">
          <div class="classcard">CSE</div>
          <div class="classcard">ECE</div>
          <div class="classcard">CIVIL</div>
        </div>

        <div class="classdetails-area" id="classdetailsarea">
            <div class="classdetails">
                <div class="code-area">CS101</div>
                <div class="title-area">REAL TIME RESEARCH PROJECT</div>
                <div class="ondate-area">
                    <input type="date">
                </div>
            </div>
        </div>
        
        <div class="studentlist-area" id="studentlistarea">
            <div class="studenttlist"><label>STUDENT LIST</label></div>
            <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSM6633</div>
                <div class="name-area">MANDA PRANATHI</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">002</div>
                <div class="rollno-area">CSM6639</div>
                <div class="name-area">NALLA SANJANA</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">003</div>
                <div class="rollno-area">CSM6656</div>
                <div class="name-area">SADINENI SAISRIJA</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">004</div>
                <div class="rollno-area">CSM6659</div>
                <div class="name-area">LAXMI SARASWATHI</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSE0526</div>
                <div class="name-area">GURRALA THANSHITHA</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSE0565</div>
                <div class="name-area">VANARASI GOURI</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>

            <div class="studentdetails">
                <div class="slno-area">001</div>
                <div class="rollno-area">CSE0561</div>
                <div class="name-area">THANGALLAPALLY RAHITHYA</div>
                <div class="checkbox-area">
                    <input type="checkbox">
                </div>
            </div>
    
           
        </div>
     </div>
     <input type="hidden" id="hiddenFacId" value=<?php echo($facid) ?>>
     <input type="hidden" id="hiddenSelectedCourseID" value=-1>
    <script src="js/jquery.js"></script>
    <script src="js/attendance.js"></script>
    <!--renamed the files just to keep the filenames
    similar, nothing more than that-->
</body>
</html>