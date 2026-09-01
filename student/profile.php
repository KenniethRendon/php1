<html>

<?php       

$StudentInfo = array ( 
    "StudentID" => "25217266",
    "FullName" => "Kennieth L. Rendon",
    "Program" => "BSIT",
    "YearLevel" => "3rd Year",
    "Section" => "3C",
    "Email" => "rendonkenneth50@gmail.com",
    "Status" => "Enrolled"

);

?>

<table border = "5">
    <?php foreach ($StudentInfo as $Info => $values) 
    { ?>
        <tr>
            <td><?php echo $Info; ?> </td>
            <td><?php echo $values; ?> </td>
        </tr>


     <?php   } ?>

</table>



</html>

