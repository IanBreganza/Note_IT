<?php
session_start();
require '../config/connection.php';  

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $table_name = "user_" . $user_id . "_events_table"; 

    // Add Event
    if (isset($_POST['event-title'], $_POST['event-desc'], $_POST['event-time'], $_POST['event-date'])) {
        $event_date = $_POST['event-date']; 
        $event_time = $_POST['event-time'];
        $event_title = $_POST['event-title'];
        $event_desc = $_POST['event-desc'];

        try {
            $stmt = $connection->prepare("INSERT INTO `$table_name` (event_date, event_time, event_title, event_desc, event_status) VALUES (?, ?, ?, ?, 'NORMAL')");
            $stmt->bind_param("ssss", $event_date, $event_time, $event_title, $event_desc);

            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Event added successfully!"]);
                // After adding the event, fetch and return the future events
                fetchFutureEvents($connection, $table_name); // Fetch future events after adding
            } else {
                echo json_encode(["status" => "error", "message" => "Error adding event: " . $stmt->error]);
            }

            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Error: " . $e->getMessage()]);
        }
    }

    // Load Events for Selected Date
    if (isset($_POST['selected_date'])) {
        $selected_date = $_POST['selected_date'];

        try {
            $stmt = $connection->prepare("SELECT event_id, event_time, event_title, event_desc, event_status FROM `$table_name` WHERE event_date = ?");
            $stmt->bind_param("s", $selected_date);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='event-item' style='border: 1px solid #ccc; padding: 10px; margin: 10px 0; background-color: green;'>";
                    echo "<p><strong>Time:</strong> " . htmlspecialchars($row['event_time']) . "</p>";
                    echo "<p><strong>Title:</strong> " . htmlspecialchars($row['event_title']) . "</p>";
                    echo "<p><strong>Description:</strong> " . htmlspecialchars($row['event_desc']) . "</p>";
                    echo "<p><strong>Status:</strong> " . htmlspecialchars($row['event_status']) . "</p>";
                    
                    if ($row['event_status'] === 'NORMAL') {
                        echo "<form method='POST' action='controllers/update_event.php' style='display:inline;'>";
                        echo "<input type='hidden' name='event_id' value='" . $row['event_id'] . "'>";
                        echo "<input type='hidden' name='new_status' value='URGENT'>";
                        echo "<button type='submit' class='urgent-button' style='background-color: red; color: white; border: none; padding: 5px;'>Mark as Urgent</button>";
                        echo "</form>";
                    } elseif ($row['event_status'] === 'URGENT') {
                        echo "<form method='POST' action='controllers/update_event.php' style='display:inline;'>";
                        echo "<input type='hidden' name='event_id' value='" . $row['event_id'] . "'>";
                        echo "<input type='hidden' name='new_status' value='NORMAL'>";
                        echo "<button type='submit' class='normal-button' style='background-color: white; color: black; border: 1px solid black; padding: 5px;'>Mark as Normal</button>";
                        echo "</form>";
                    }

                    echo "</div>";
                }
            } else {
                echo "<p>No events found for this date.</p>";
            }

            $stmt->close();
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

// Fetch urgent events within the next 7 days
if (isset($_POST['fetch_urgent'])) {
    $today = new DateTime();
    $endDate = clone $today;
    $endDate->modify('+7 day');

    $todayFormatted = $today->format('Y-m-d');
    $endDateFormatted = $endDate->format('Y-m-d');

    try {
        $stmt = $connection->prepare("SELECT event_id, event_date, event_time, event_title, event_desc, event_status FROM `$table_name` WHERE event_status = 'URGENT' AND event_date BETWEEN ? AND ?");
        $stmt->bind_param("ss", $todayFormatted, $endDateFormatted);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                // Clip 
                echo "<div class='event-item' style='border: 1px solid #ccc; padding: 10px; margin: 10px 0; background-color: #3C3D37;'>";
                echo "<p><strong><span style='color: #ecdfcc;'>Date:</span></strong> " . htmlspecialchars($row['event_date']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Time:</span></strong> " . htmlspecialchars($row['event_time']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Title:</span></strong> " . htmlspecialchars($row['event_title']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Descirption:</span></strong> " . htmlspecialchars($row['event_desc']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Status:</span></strong> " . htmlspecialchars($row['event_status']) . "</p>";
                echo "</div>";
            }

        } else {
            echo "<p>No urgent matters for the next 7 days.</p>";
        }

        $stmt->close();
    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}


// Fetch future events within the next 7 days
if (isset($_POST['fetch_future'])) {
    fetchFutureEvents($connection, $table_name);
}
} else {
    echo "Session user_id is not set!";
    header("Location: LogIn.php");
    exit();
}

// Function to fetch future events
function fetchFutureEvents($connection, $table_name) {
    $today = new DateTime();
    $endDate = clone $today;
    $endDate->modify('+7 day');

    $todayFormatted = $today->format('Y-m-d');
    $endDateFormatted = $endDate->format('Y-m-d');

    try {
        $stmt = $connection->prepare("SELECT event_date, event_time, event_title, event_desc, event_status FROM `$table_name` WHERE event_date > ? AND event_date <= ?");
        $stmt->bind_param("ss", $todayFormatted, $endDateFormatted);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $eventDate = new DateTime($row['event_date']);
                $dayOfWeek = $eventDate->format('l');

                // clip
                echo "<div class='event-item' style='border: 1px solid #ccc; padding: 10px; margin: 10px 0; background-color: #3C3D37;'>";
                echo "<p><strong><span style='color: #ecdfcc;'>Date:</span></strong> " . htmlspecialchars($row['event_date']) . " (" . $dayOfWeek . ")</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Time:</span></strong> " . htmlspecialchars($row['event_time']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Title:</span></strong> " . htmlspecialchars($row['event_title']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Description:</span></strong> " . htmlspecialchars($row['event_desc']) . "</p>";
                echo "<p><strong><span style='color: #ecdfcc;'>Status:</span></strong> " . htmlspecialchars($row['event_status']) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No future events for the next 7 days.</p>";
        }

        $stmt->close();
    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>
