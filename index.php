<!-- to call dbConfig.php to index.php-->
<?php require_once "Core/dbConfig.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock Concert Attendance System</title>
    <!-- Simple styling to center the content and tables -->
    <style>
        body {
            text-align: center; /* Centers text and inline elements */
            font-family: Arial, sans-serif;
            margin-top: 50px;
        }
        table {
            margin: 0 auto; /* Centers the table itself */
            border-collapse: collapse;
            width: 70%; /* Adjusts the table width */
            margin-bottom: 40px;
        }
        th, td {
            border: 1px solid #000; /* Simple black border */
            padding: 10px;
        }
        th {
            background-color: #f2f2f2; /* Light gray background for headers */
        }
    </style>
</head>
<body>

    <!-- Concerts Table -->
    <h2>Concerts List</h2>
    <table>
        <tr>
            <th>Concert ID</th>
            <th>Name</th>
            <th>Artist</th>
            <th>Date</th>
            <th>Venue</th>
        </tr>
        <?php
        // Fetch and display all concerts from the database
        $stmtConcerts = $pdo->query("SELECT * FROM Concerts");
        while ($row = $stmtConcerts->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['ConcertID']}</td>
                    <td>{$row['ConcertName']}</td>
                    <td>{$row['ArtistName']}</td>
                    <td>{$row['ConcertDate']}</td>
                    <td>{$row['Venue']}</td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Tickets Table -->
    <h2>Tickets List</h2>
    <table>
        <tr>
            <th>Ticket ID</th>
            <th>Type</th>
            <th>Price</th>
        </tr>
        <?php
        // Fetch and display all tickets from the database
        $stmtTickets = $pdo->query("SELECT * FROM Tickets");
        while ($row = $stmtTickets->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['TicketID']}</td>
                    <td>{$row['TicketType']}</td>
                    <td>{$row['Price']}</td>
                  </tr>";
        }
        ?>
    </table>

    <!-- Demonstrating fetchAll() and print_r() with <pre> tags -->
    <h2>Fetch All (All User Ticket Purchases)</h2>
    <div style="text-align: left; width: 70%; margin: 0 auto; background: #fff; padding: 10px; border: 1px solid #000;">
        <?php
        // Query to join User, Ticket, and Concert to show who bought what
        $stmtUserTickets = $pdo->query("
            SELECT Users.name AS Attendee, Tickets.TicketType, Tickets.Price, Concerts.ConcertName 
            FROM Tickets 
            JOIN Users ON Tickets.AddedBy = Users.UserID 
            JOIN Concerts ON Tickets.ConcertID = Concerts.ConcertID
        ");
        
        // Demonstrating fetchAll()
        $allPurchases = $stmtUserTickets->fetchAll(PDO::FETCH_ASSOC);
        
        // Using print_r() with <pre> tags
        echo "<pre>";
        print_r($allPurchases);
        echo "</pre>";
        ?>
    </div>

    <!-- Demonstrating fetch() and print_r() with <pre> tags -->
    <h2>Fetch (Single User Ticket Purchase)</h2>
    <div style="text-align: left; width: 70%; margin: 0 auto; background: #fff; padding: 10px; border: 1px solid #000; margin-bottom: 40px;">
        <?php
        // Running the query again specifically for fetch()
        $stmtFetch = $pdo->query("
            SELECT Users.name AS Attendee, Tickets.TicketType, Tickets.Price, Concerts.ConcertName 
            FROM Tickets 
            JOIN Users ON Tickets.AddedBy = Users.UserID 
            JOIN Concerts ON Tickets.ConcertID = Concerts.ConcertID
        ");
        
        // Demonstrating fetch() to get a single record
        $singlePurchase = $stmtFetch->fetch(PDO::FETCH_ASSOC);
        
        // Using print_r() with <pre> tags
        echo "<pre>";
        print_r($singlePurchase);
        echo "</pre>";
        ?>
    </div>

    <!-- Demonstrating Insertion -->
    <h2>Demonstration of Insertion</h2>
    <div style="text-align: left; width: 70%; margin: 0 auto; background: #fff; padding: 10px; border: 1px solid #000; margin-bottom: 40px;">
        <?php
        // A simple query to insert a new record into the Users table
        $sql = "INSERT INTO Users (name, email, phoneNum) VALUES ('John Smith', 'john@gmail.com', '09123456789')";
        
        // Execute the query directly
        $stmtInsert = $pdo->query($sql);
        
        // Simple check to see if it worked
        if ($stmtInsert) {
            echo "Code executed! Record inserted successfully into the database.";
        } else {
            echo "Failed to insert record.";
        }
        ?>
    </div>

    <!-- Demonstrating Deletion -->
    <h2>Demonstration of Deletion</h2>
    <div style="text-align: left; width: 70%; margin: 0 auto; background: #fff; padding: 10px; border: 1px solid #000; margin-bottom: 40px;">
        <?php
        // A simple query to delete a record from the Users table
        $sqlDelete = "DELETE FROM Users WHERE name = 'John Smith'";
        
        // Execute the query directly
        $stmtDelete = $pdo->query($sqlDelete);
        
        // Simple check to see if it worked
        if ($stmtDelete) {
            echo "Code executed! Record(s) deleted successfully from the database.";
        } else {
            echo "Failed to delete record.";
        }
        ?>
    </div>

    <!-- Demonstrating Updating -->
    <h2>Demonstration of Updating</h2>
    <div style="text-align: left; width: 70%; margin: 0 auto; background: #fff; padding: 10px; border: 1px solid #000; margin-bottom: 40px;">
        <?php
        // A simple query to update a record in the Users table
        $sqlUpdate = "UPDATE Users SET phoneNum = '09876543210' WHERE name = 'Christian PH'";
        
        // Execute the query directly
        $stmtUpdate = $pdo->query($sqlUpdate);
        
        // Simple check to see if it worked
        if ($stmtUpdate) {
            echo "Code executed! Record updated successfully in the database.";
        } else {
            echo "Failed to update record.";
        }
        ?>
    </div>

    <!-- Demonstrating HTML Table Rendering -->
    <h2>Demonstrating HTML Table Rendering</h2>
    <div style="width: 70%; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #000; margin-bottom: 40px;">
        <p style="text-align: left; margin-top: 0;">Rendering the <strong>Users</strong> table using a simple loop:</p>
        <table style="width: 100%; margin: 0;">
            <tr>
                <th>UserID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
            <?php
            // Step 1: Execute a simple query
            $stmtUsers = $pdo->query("SELECT * FROM Users");
            
            // Step 2: Loop through the result set and render HTML table rows
            while ($row = $stmtUsers->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['UserID']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                      </tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>