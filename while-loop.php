<table border="1">
    <th>No</th>
    <th>Nama</th>
<?php
$i = 1;

do {
  echo "
    <tr>
        <td>".$i."</td>
        <td>Andre ".$i."</td>
  
     </tr>";
  $i++;
} while ($i < 1000);

?>
</table>