<?php
// user_dashboard.php

echo "=== User Dashboard ===\n\n";

/* 
-------------------------------------
Task 1: Profile & Dynamic Messages (Ternaries)
-------------------------------------
*/

$username = "Jasper";
$role = "member";        // Try: "administrator", "moderator", "member", "guest"
$isActive = true;        // Try: false
$isPremium = false;      // Try: true
$lastLoginDaysAgo = 3;   // Try: 0, 1, 5, etc.

// Welcome message using ternary
$welcomeMsg = ($role === "administrator") 
                ? "Welcome back, Admin $username!" 
                : "Welcome back, $username!";
echo $welcomeMsg . "\n";

// Last login message using ternary
$loginMsg = ($lastLoginDaysAgo <= 1) 
                ? "You recently logged in." 
                : "It's been $lastLoginDaysAgo days since your last login.";
echo $loginMsg . "\n\n";


/* 
-------------------------------------
Task 2: Feature Access (If / Else If / Else)
-------------------------------------
*/

echo "=== Feature Access ===\n";

if (!$isActive) {
    echo "Your account is inactive. Please contact support.\n\n";
} elseif ($role === "administrator") {
    echo "You have full access to all features.\n\n";
} elseif ($role === "moderator") {
    echo "You can manage community content.\n";
    if ($isPremium) {
        echo "As a premium moderator, you also get advanced tools.\n\n";
    } else {
        echo "\n";
    }
} elseif ($role === "member") {
    echo "You can browse and post content.\n";
    if ($isPremium) {
        echo "As a premium member, you enjoy exclusive perks!\n\n";
    } else {
        echo "\n";
    }
} else {
    echo "You are a guest. Please register to access more features.\n\n";
}


/* 
-------------------------------------
Task 3: Notification Preferences (Switch)
-------------------------------------
*/

echo "=== Notification Preferences ===\n";

$notificationPreference = "sms";  // Try: "email", "sms", "both", "none", "other"

switch ($notificationPreference) {
    case "email":
        echo "You will receive notifications via Email.\n";
        break;
    case "sms":
        echo "You will receive notifications via SMS.\n";
        break;
    case "both":
        echo "You will receive notifications via both Email and SMS.\n";
        break;
    case "none":
        echo "You have opted out of notifications.\n";
        break;
    default:
        echo "Invalid notification preference selected.\n";
}

?>
