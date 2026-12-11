<?php

error_reporting(E_ALL ^ E_WARNING);
    $pdo = new PDO("mysql:host=localhost;dbname=mydb;charset=utf8","root","");

    if(isset($_POST['submit'])){
		
		
		
        $name = $_POST['name'];
		$category = $_POST['category'];
		$priority = $_POST['priority'];
		$duedate = $_POST['duedate'];
        $id = $_POST['id']; 
        $viewdropdown = $_POST['viewdropdown'];
        $sth = $pdo->prepare("INSERT INTO todos (name, category, priority, duedate, viewdropdown) VALUES ('".$name."', '".$category."', '".$priority."', '".$duedate."', '".$viewdropdown."')");
     $sth->execute();
				
	
    }
	
	elseif(isset($_POST['delete'])){
        $id = $_POST['id'];
$stmt = $pdo->prepare("DELETE FROM todos WHERE id = :id");
$stmt->execute(['id' => $id]);    }
?>


<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>To Do List for CSI 3450</title>
    
    <link rel="stylesheet" href="googleapifont.css">
    <link rel="stylesheet" href="milligram.css">
		<head>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">
</head>
<style>
.button-black {
 background-color: black;
 border-color: black;
 </style>
	
	
	
	
	
    <link rel= "stylesheet" href ="formatting.css">

	
	
 </head>

<body class="container">




	<br>
	<br>
    <h1 align ="center;font-family:Google Sans;">To Do List</h1>
	
		
	
	
	
	
	
	
    
	
	
	
        <form method="post" action="">
        
	<div class="form-row">	
		<label for ="taskname">Enter a Task</label>
        <input type="text" style= "border:1px solid #000" name="name" value="">
		<label for ="duedate">Due Date:</label>
		<input style= "border:1px solid #000" type ="date" name="duedate" value="duedate">
		</div>
  <style>
    .form-row {
  display: flex;
  align-items: center; /* Vertically centers the label with the input */
  gap: 10px;           /* Adds space between the label and input */
  margin-bottom: 12px;
   white-space: nowrap; 
}

.form-row label {
  width: 200px;        /* Optional: fixed width aligns multiple inputs neatly */
}

</style>
<div class="form-row">
  <label for="categories">Category</label>
  <select style= "border:1px solid #000" id="category" name="category">
    <option value="Work">Work</option>
    <option value="School">School</option>
    <option value="Social">Social</option>
    <option value="Personal">Personal</option>
  </select>

  <label for="Priorities">Priority</label>
  <select style= "border:1px solid #000" id="priority" name="priority">
    <option value="1">1</option>
    <option value="2">2</option>
    <option value="3">3</option>
	<option value ="4">4</option>
  </select>

  </div>
 <input type="submit" name="submit" value="Add Task">
</form>
    
    
   
<?php
    $sth = $pdo->prepare("SELECT * FROM todos");
    $sth->execute();
    
    foreach($sth as $row) {
?>
            <tr>
                <td><span style="font-weight: bold">Task Name:</span><?= htmlspecialchars($row['name'])?><br></td>
				<td><span style="font-weight: bold">Category:</span> <?= htmlspecialchars($row['category']) ?><br></td>
				<td><span style="font-weight: bold">Priority:</span> <?= htmlspecialchars($row['priority']) ?><br></td>
				<td><span style="font-weight: bold">Due Date:</span> <?= htmlspecialchars($row['duedate'])?><br></td>
				<td><span style="font-weight: bold">View Dropdown:</span><?= htmlspecialchars($row['viewdropdown'])?><br></td></p>
		

        <tbody>



                    <form method="POST">
                        <button type="submit" name="delete">Remove Task</button>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="delete" value="true">
                    </form>
                </td>
            </tr>
<?php
    }
?>
        </tbody>
    </table>
</body>
</html>