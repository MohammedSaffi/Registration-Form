<?php
// Start session (if needed for future use)
session_start();

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate input data
    $firstName = isset($_POST['firstName']) ? htmlspecialchars(trim($_POST['firstName'])) : '';
    $lastName = isset($_POST['lastName']) ? htmlspecialchars(trim($_POST['lastName'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $dateOfBirth = isset($_POST['dateOfBirth']) ? htmlspecialchars(trim($_POST['dateOfBirth'])) : '';
    $gender = isset($_POST['gender']) ? htmlspecialchars(trim($_POST['gender'])) : '';
    $address = isset($_POST['address']) ? htmlspecialchars(trim($_POST['address'])) : '';
    $city = isset($_POST['city']) ? htmlspecialchars(trim($_POST['city'])) : '';
    $state = isset($_POST['state']) ? htmlspecialchars(trim($_POST['state'])) : '';
    $pinCode = isset($_POST['pinCode']) ? htmlspecialchars(trim($_POST['pinCode'])) : '';
    $country = isset($_POST['country']) ? htmlspecialchars(trim($_POST['country'])) : '';
    $education = isset($_POST['education']) ? htmlspecialchars(trim($_POST['education'])) : '';
    $comments = isset($_POST['comments']) ? htmlspecialchars(trim($_POST['comments'])) : '';
    
    // Validate required fields
    $errors = [];
    
    if (empty($firstName)) $errors[] = 'First Name is required';
    if (empty($lastName)) $errors[] = 'Last Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid Email is required';
    if (empty($phone)) $errors[] = 'Phone Number is required';
    if (empty($dateOfBirth)) $errors[] = 'Date of Birth is required';
    if (empty($gender)) $errors[] = 'Gender is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (empty($city)) $errors[] = 'City is required';
    if (empty($state)) $errors[] = 'State is required';
    if (empty($pinCode)) $errors[] = 'Pin Code is required';
    if (empty($country)) $errors[] = 'Country is required';
    if (empty($education)) $errors[] = 'Education Level is required';
    
    // If there are errors, display them
    if (!empty($errors)) {
        echo '<div class="error-message">';
        echo '<strong>Please fix the following errors:</strong><ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul></div>';
        exit;
    }
    
    // Format date for display
    $formattedDate = date('F j, Y', strtotime($dateOfBirth));
    
    // Display formatted results
    ?>
    <div class="success-message">
        ✓ Registration submitted successfully!
    </div>
    
    <h2>Registration Details</h2>
    
    <div class="result-data">
        <div class="result-item">
            <div class="result-label">Full Name</div>
            <div class="result-value"><?php echo $firstName . ' ' . $lastName; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Email Address</div>
            <div class="result-value"><?php echo $email; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Phone Number</div>
            <div class="result-value"><?php echo $phone; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Date of Birth</div>
            <div class="result-value"><?php echo $formattedDate; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Gender</div>
            <div class="result-value"><?php echo $gender; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Address</div>
            <div class="result-value"><?php echo nl2br($address); ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">City</div>
            <div class="result-value"><?php echo $city; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">State</div>
            <div class="result-value"><?php echo $state; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Pin Code</div>
            <div class="result-value"><?php echo $pinCode; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Country</div>
            <div class="result-value"><?php echo $country; ?></div>
        </div>
        
        <div class="result-item">
            <div class="result-label">Education Level</div>
            <div class="result-value"><?php echo $education; ?></div>
        </div>
        
        <?php if (!empty($comments)): ?>
        <div class="result-item">
            <div class="result-label">Additional Comments</div>
            <div class="result-value"><?php echo nl2br($comments); ?></div>
        </div>
        <?php endif; ?>
    </div>
    
    <div style="text-align: center; margin-top: 30px;" class="button-group">
        <button onclick="window.print()" class="print-btn" style="padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; margin-right: 15px;">
            🖨️ Print Registration
        </button>
        <button onclick="window.location.href='index.html'" style="padding: 12px 30px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600;">
            Submit Another Registration
        </button>
    </div>
    
    <?php
    
    // Database connection and insertion (optional - uncomment to use)
    
    try {
        $host = 'localhost';
        $dbname = 'registration_db';
        $username = 'root';
        $password = '';
        
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("INSERT INTO registrations 
            (first_name, last_name, email, phone, date_of_birth, gender, address, city, state, pin_code, country, education, comments, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        
        $stmt->execute([
            $firstName, $lastName, $email, $phone, $dateOfBirth, $gender, 
            $address, $city, $state, $pinCode, $country, $education, $comments
        ]);
        
        echo '<div class="success-message" style="margin-top: 20px;">
                ✓ Data has been saved to the database successfully!
              </div>';
    } catch (PDOException $e) {
        echo '<div class="error-message" style="margin-top: 20px;">
                Database error: ' . htmlspecialchars($e->getMessage()) . '
              </div>';
    }
    
    
} else {
    // If accessed directly without POST, redirect to form
    header('Location: index.html');
    exit;
}
?>

