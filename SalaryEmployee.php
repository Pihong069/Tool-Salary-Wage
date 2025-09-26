<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
        background-color: #f2f2f2;
    }
    .box_input{
        width: 400px;
        height: auto;
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin: auto;
    }
    .box_input h1{
        text-align: center;
        color: #333;
        margin-bottom: 20px;
        font-family: 'Khmer OS Battambang', sans-serif;
    }
    .box_input input[type="text"], input[type="number"]{
        width: 100%;
        padding: 10px;
        margin: 10px -10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .box_input input[type="submit"]{
        width: 100%;
        padding: 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .box_input input[type="submit"]:hover{
        background-color: #45a049;
    }
    .box_result{
        width: 90%;
        height: auto;
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin: auto;
        margin-top: 20px;
        
        
    }
    .box_result h1{
        text-align: center;
        color: #333;
        margin-bottom: 20px;
        font-family: 'Khmer OS Battambang', sans-serif;
    }
    table {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    table td, table th {
        border: 1px solid #ddd;
        padding: 8px;
    }

    table tr:nth-child(even){background-color: #f2f2f2;}

    table tr:hover {background-color: #ddd;}

    table th {
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: center;
        background-color: #4CAF50;
        color: white;
    }
    table td {
        text-align: center;
    }
</style>
<body>
    <div>
        <div class="box_input">
        <H1>តារាងទិន្នន័យការងារបុគ្កលិក</H1>
        <form action="" method="post">
            Name: <input type="text" name="name" required><br>
            Salary: <input type="number" name="salary" required><br>
            Bonus: <input type="number" name="bonus" required><br>
            WorkDay: <input type="number" name="workingInMonth" required><br>
            Over Time: <input type="number" name="overtime" required><br>
            Late Time: <input type="number" name="latetime" required><br>
            <input type="submit" value="Submit" onclick="inputData()">
        </div>
        <?php
    //Variable I
        $name = null;
        $salary = null;
        $bonus = null;
        //Variable II
        $workingDays = 26;
        $workingInMonth = null;   
        $workingTime = 8;
        $overtime = null;
        $latetime = null;
        //Variable III
        $OTwage = null;
        $dailyWage = null;
        $Total = null;
        $TaxSalary = null;
        $TotalSalary = null;
    //Function Input Data
        $name = $_POST['name'];
        $salary = $_POST['salary'];
        $bonus = $_POST['bonus'];
        $workingInMonth = $_POST['workingInMonth'];
        $overtime = $_POST['overtime'];
        $latetime = $_POST['latetime'];
    //Function Process Data

    $dailyWage = $salary / $workingDays * $workingInMonth;

    $OTwage = $salary / $workingDays / $workingTime * $overtime;

    $latetime = $salary / $workingDays / $workingTime * $latetime;

    //Total Fisrt

    $Total = $dailyWage + $OTwage + $bonus - $latetime;

    //Tax Salary
    function taxSalary($Total){
        if($Total <= 150){
            $TaxSalary = 0;
        }elseif($Total > 150 && $Total <= 300){
            $TaxSalary = $Total * 0.005;
        }elseif($Total > 301 && $Total <= 500){
            $TaxSalary = $Total * 0.01;
        }elseif($Total > 501 && $Total <= 750){
            $TaxSalary = $Total * 0.02;
        }elseif($Total > 751 && $Total <= 1000){
            $TaxSalary = $Total * 0.03;
        }elseif($Total > 1001 && $Total <= 2000){
            $TaxSalary = $Total * 0.05;
        }elseif($Total > 2001 && $Total <= 5000){
            $TaxSalary = $Total * 0.1;
        }else{
            $TaxSalary = $Total * 0.2;
        }
        return $TaxSalary;
    }

    

    

           
    
    //Output
    

    
    ?>
    
    <div class="box_result">
        <h1>បញ្ជីបើកប្រាក់់ខែបុគ្គលិក</h1>
        <table>
            <tr>
                <th>ឈ្មោះ</th>
                <th>ប្រាក់ខែគោល</th>
                <th>ប្រាក់បន្ថែម</th>
                <th>ប្រាក់ខែប្រចាំថ្ងៃ</th>
                <th>ប្រាក់ម៉ោងបន្ថែម</th>
                <th>ម៉ោងមកយឺត</th>
                <th>ពន្ធ</th>
                <th>ប្រាក់សរុបក្រោយពន្ធ</th>
            </tr>
            <tr>
                <td><?php echo $name; ?></td>
                <td><?php echo "$".number_format($salary); ?></td>
                <td><?php echo "$".number_format($bonus); ?></td>
                <td><?php echo "$".number_format($dailyWage); ?></td>
                <td><?php echo "$".number_format($OTwage); ?></td>
                <td><?php echo "-$".number_format($latetime); ?></td>
                <td><?php echo "-$".number_format(taxSalary($Total)); ?></td>
                <td><?php echo "$".number_format($Total - taxSalary($Total)); ?></td>
            </tr>
        </table>
    </div>
    </div>
    
</body>
</html>