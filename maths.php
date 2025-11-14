    <!DOCTYPE html>
    <html>
   
      
      <head>
    
        <title>PHP Calculator</title>
    </head>
   
      
      <body>
        
        
        <h2>Enter 4 Numbers</h2>
        
        
       <form>
            
          <input type="number" step="any" name="num1" placeholder="number 1" required>        
          <input type="number" step="any" name="num2" placeholder="number 2" required>        
          <input type="number" step="any" name="num3" placeholder="number 3" required>
          <input type="number" step="any" name="num4" placeholder="number 4" required>
          
          <select name="operator" >
            <option>None</option>
            <option>Add</option>
            <option>Subtract</option>
            <option>Divide</option>
            <option>Multiply</option>
            <option>Combine</option>
          </select>
          
          
          <br>
          
          <button type="Submit" name="Submit" value="Submit" >Calculate</button>
        
        </form>
        
        <p> Awnser :</p>
<?php
        if (isset($_GET['Submit'])){
          $r1 = $_GET['num1'];
          $r2 = $_GET['num2'];
          $r3 = $_GET['num3'];
          $r4 = $_GET['num4'];
          $operator = $_GET['operator'];
            switch($operator){
              case "None":
            echo "Please select a method";
            break; 
            case "Add":
            echo $r1 + $r2 + $r3 + $r4;
            break; 
            case "Subtract":
            echo $r1 - $r2 - $r3 - $r4;
            break; 
            case "Divide":
            echo $r1 / $r2 / $r3 / $r4;
            break; 
            case "Multiply":
            echo $r1 * $r2 * $r3 * $r4;
            break;
              case "Combine":
            echo $r1 * $r2 + $r3 / $r4; 
            echo "(num1 * num2 + num3 / num4)";
              break; 
          }
        }
        ?>

      </body>
      </html>