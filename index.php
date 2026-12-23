
<?php
require 'connect.php';

// Insert pet information
if (isset($_POST['submit'])) {

    $petName = $_POST['petName'];
    $species = $_POST['species'];

    $sql = "INSERT INTO exam_pets (petName, species)
            VALUES (:petName, :species)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':petName', $petName);
    $stmt->bindParam(':species', $species);

    $stmt->execute();

    header("Location: index.php");
    exit();
}

// Read all pets
$sql = "SELECT * FROM exam_pets";
$stmt = $pdo->query($sql);
$pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pet Registration System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Pet Registration System</h1>

    <form method="POST" action="index.php">

        <label>Pet Name:</label>
        <input type="text" name="petName" required>

        <label>Species:</label>
        <select name="species" required>
            <option value="">Select Species</option>
            <option value="Dog">Dog</option>
            <option value="Cat">Cat</option>
            <option value="Other">Other</option>
        </select>

        <button type="submit" name="submit">Register Pet</button>

    </form>

    <h2>Registered Pets</h2>

    <div class="container">

        <?php foreach ($pets as $pet): ?>

            <div class="card">

                <p>
                    <strong>Pet ID:</strong>
                    <?php echo htmlspecialchars($pet['petID']); ?>
                </p>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($pet['petName']); ?>
                </p>

                <p>
                    <strong>Species:</strong>
                    <?php echo htmlspecialchars($pet['species']); ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</body>
</html>
