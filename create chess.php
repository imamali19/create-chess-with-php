<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        td{
            font-size: 20px;
        }
        #black{
            background-color:black;
        }
        </style>
</head>
<body>
    <h1> Table Generator </h1>
    <table border="2" cellpadding="20"> 

        <?php
        $setr = 6;
        $sutun = 6;
        for($i = 0; $i < $setr; $i++)
        {
            echo '<tr>';
            for($j = 0; $j < $sutun; $j++)
            {
                
                
                if(($i+$j)%2==1){
                    echo '<td id="black">';
                    echo '</td>';
                }
                else {
                    echo '<td>';
                    echo '</td>';
                }
                    
               
            }
            echo '</tr>';
            
        }

          

        ?>
        
</table>
</body>
</html>