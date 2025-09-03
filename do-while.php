<table border="1">
    <tr>
        <th>NO</th>
        <th>NAMA</th>
    </tr>
    <?php
    $i = 0;
    do {
        echo "
        <tr>
            <td>".$i."</td>
            <td>Nana ".$i."</td>
        </tr>";
        $i++;
    } while ($i <= 1000);
    ?>
</table>