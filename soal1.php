<?php
$jml = $_GET['jml']; // ambil dari query string
echo "<table border=1 cellpadding=5 cellspacing=0>\n";

for ($a = $jml; $a > 0; $a--) {
    // Hitung total setiap row
    $total = 0;
    for ($b = $a; $b > 0; $b--) {
        $total += $b;
    }

    // Cetak row total di atas
    echo "<tr><td colspan='$a' align='center'><b>Total: $total</b></td></tr>\n";

    // Cetak row angka
    echo "<tr>\n";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    echo "</tr>\n";
}

echo "</table>";
?>
