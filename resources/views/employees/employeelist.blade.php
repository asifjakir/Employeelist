<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee List</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        table.dataTable thead {
            background: linear-gradient(90deg, #1abc9c, #16a085);
            color: white;
        }

        table.dataTable thead input {
            width: 100%;
            box-sizing: border-box;
            padding: 5px;
            border-radius: 5px;
            border: none;
        }

        table.dataTable tbody tr:nth-child(even) {
            background: #ecf0f1;
        }

        table.dataTable tbody tr:hover {
            background: #d1f2eb;
        }

        .dt-button {
            background: #e67e22 !important;
            color: white !important;
            border-radius: 5px !important;
            padding: 5px 10px !important;
            margin-right: 5px !important;
        }

        /* Responsive table */
        @media (max-width: 768px) {
            table.dataTable thead th, table.dataTable tbody td {
                font-size: 12px;
                padding: 6px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Employee List</h2>

    <table id="employeeTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Office</th>
                <th>Age</th>
                <th>Start Date</th>
                <th>Salary</th>
            </tr>
            <!-- Column search inputs -->
            <tr id="filterrow">
                <th><input type="text" placeholder="Search Name" /></th>
                <th><input type="text" placeholder="Search Position" /></th>
                <th><input type="text" placeholder="Search Office" /></th>
                <th><input type="text" placeholder="Search Age" /></th>
                <th><input type="text" placeholder="Search Start Date" /></th>
                <th><input type="text" placeholder="Search Salary" /></th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $emp)
            <tr>
                <td>{{ $emp->name }}</td>
                <td>{{ $emp->position }}</td>
                <td>{{ $emp->office }}</td>
                <td>{{ $emp->age }}</td>
                <td>{{ $emp->start_date }}</td>
                <td>{{ $emp->salary }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    // Initialize DataTable
    var table = $('#employeeTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'excel', 'csv', 'pdf', 'print'],
        orderCellsTop: true,
        fixedHeader: true,
        pageLength: 10
    });

    // Apply column-specific search
    $('#employeeTable thead tr#filterrow th').each(function (i) {
        $('input', this).on('keyup change', function () {
            if (table.column(i).search() !== this.value) {
                table
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });
});
</script>

</body>
</html>
