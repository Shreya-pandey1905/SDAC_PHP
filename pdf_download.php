<?php
include "db.php";
require 'vendor/autoload.php';

$result = $conn->query("select * from books");

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('times', 'B', 12);

$pdf->Cell(0, 10, 'Books Table', 0, 1, 'C');

$html = '<table border="1" cellpadding="4">
<tr>
    <th>BID</th>
    <th>Book Title</th>
    <th>Book Author</th>
    <th>Genre</th>
    <th>Availabel Copies</th>
</tr>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
        <td>'.$row["bid"].'</td>
        <td>'.$row["btitle"].'</td>
        <td>'.$row["aname"].'</td>
        <td>'.$row["genre"].'</td>
        <td>'.$row["availablec"].'</td>
    </tr>';
}

$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('Books.pdf', 'D');
?>