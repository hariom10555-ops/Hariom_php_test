<?php
include 'db.php';
require "vendor/autoload.php";
$result=$conn->query("select * from books");
$pdf=new TCPDF();
$pdf->AddPage();
$pdf->setFont("times","I",12);
$pdf->Cell("0","20","Books table","0","1","C");
$html='<table>
        <tr>
            <th>ID</th>
            <th>TITLE</th>
            <th>NAME</th>
            <th>GENRE</th>
            <th>AVAILABLE</th>
        </tr>';
        while ($row=$result->fetch_assoc()) {
            $html.='<tr>
            <td>'.$row["id"].'</td>
            <td>'.$row["title"].'</td>
            <td>'.$row["name"].'</td>
            <td>'.$row["genre"].'</td>
            <td>'.$row["available"].'</td>
            <tr>';
             
            $html.='</table>';
            $pdf->writeHTML($html,true,false,true,false,"");
            $pdf->Output("book.pdf","D");
        }

?>