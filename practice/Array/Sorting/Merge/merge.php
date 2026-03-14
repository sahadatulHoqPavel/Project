      <?php
      
      function mergeSort(&$arr, $left, $right) {
          if ($left < $right) {
              $mid = intdiv($left + $right,2);
              mergeSort($arr, $left, $mid);
              mergeSort($arr, $mid + 1, $right);
              merge($arr, $left, $mid, $right);
          
          }
      }
      
      function merge(&$arr, $left, $mid, $right) {
          $temp = [];
          $i = $left;
          $j = $mid + 1;
          $k = $left;
      
          while ($i <= $mid && $j <= $right) {
              if ($arr[$i] <= $arr[$j]) {
                  $temp[$k] = $arr[$i];
                  $i++;
              } else {
                  $temp[$k] = $arr[$j];
                  $j++;
              }
              $k++;
          }
      
          while ($i <= $mid) {
              $temp[$k] = $arr[$i];
              $i++;
              $k++;
          }
      
          while ($j <= $right) {
              $temp[$k] = $arr[$j];
              $j++;
              $k++;
          }
      
          for ($i = $left; $i <= $right; $i++) {
              $arr[$i] = $temp[$i];
          }
      }   
      $a = [];
        echo "Input Number: \n";
      fscanf(STDIN,"%d", $n);
        echo "Input Array Items: \n";
      for ($i = 0; $i < $n; $i++) {
          fscanf(STDIN,"%s", $a[$i]);  
      }
      
      mergeSort($a, 0, $n - 1);
    echo "OutPut \n";
      foreach ($a as $value) {
          echo $value ." ";
      }
      echo "\n"; 
      
      






      
    ?>
