<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    // include "../Includes/header.php";
    require "../db.php";

$stmt = $pdo->query(
    "SELECT 
    i.id, 
    i.item_name, 
    i.description, 
    i.item_group, 
    i.location, 
    h.student_id, 
    h.datetime_loan, 
    h.datetime_return, 
    h.datetime_returnby, 
    h.return_condition
FROM item_id as i
JOIN history AS h
ON h.item_id = i.id
    ORDER BY h.datetime_loan
");
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Geschiedenis</title>
    </head>
        <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #f2f2f2; }
        a { text-decoration: none; margin-right: 8px; }
    </style>
<body> 


<script>
    // W3 schools sort table origin
function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}

function sortTableNR(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  dir = "asc";

  while (switching) {
    switching = false;
    rows = table.rows;

    for (i = 1; i < (rows.length - 1); i++) {
      shouldSwitch = false;

      // Use n so the function sorts whichever numeric column was clicked.
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];

      if (dir == "asc") {
        if (Number(x.innerHTML) > Number(y.innerHTML)) {
          shouldSwitch = true;
          break;
        }
      } else if (dir == "desc") {
        if (Number(x.innerHTML) < Number(y.innerHTML)) {
          shouldSwitch = true;
          break;
        }
      }
    }

    if (shouldSwitch) {
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      switchcount++;
    } else {
      // If ascending needed no swaps, try descending.
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}
</script>

<div class="form-container">
    <table id="myTable">
        <thead>
            <tr>
                <th onclick="sortTableNR(0)">Item ID</th>
                <th onclick="sortTable(1)">Item Naam</th>
                <th onclick="sortTable(2)">Beschrijving</th>
                <th onclick="sortTable(3)">Groep</th>
                <th onclick="sortTable(4)">Locatie</th>
                <th onclick="sortTableNR(5)">Geleend aan</th>
                <th onclick="sortTable(6)">Datum Uitlening</th>
                <th onclick="sortTable(7)">Datum Retour Limiet</th>
                <th onclick="sortTable(8)">Datum Retour</th>
                <th onclick="sortTable(9)">Retour Conditie</th>
                
            </tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['item_name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['item_group']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= htmlspecialchars($row['student_id'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['datetime_loan'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['datetime_returnby'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['datetime_return'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['return_condition'] ?? 'nvt', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</a>
</div>