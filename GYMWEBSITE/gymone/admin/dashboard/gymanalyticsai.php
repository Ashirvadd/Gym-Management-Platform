<?php
session_start();
function callGroqAI($prompt) {
    // Load Groq API key from environment to avoid hard-coding secrets.
    $apiKey = getenv('GROQ_API_KEY');
    if (!$apiKey) {
        return 'Groq API key is not configured on the server.';
    }
    $url = "https://api.groq.com/v1/chat/completions";
    $data = [
        "model" => "llama3-70b-8192",
        "messages" => [
            ["role" => "user", "content" => $prompt]
        ]
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $apiKey",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);
    $result = json_decode($response, true);
    return $result['choices'][0]['message']['content'] ?? 'No response from AI.';
}
$aiResponse = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['admin_prompt'])) {
    $adminPrompt = $_POST['admin_prompt'];
    $aiResponse = callGroqAI($adminPrompt);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>GymAnalyticsAI - Admin AI Assistant</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        .gymai-box { max-width: 600px; margin: 40px auto; padding: 20px; background: #f8f8f8; border-radius: 8px; }
        textarea { width: 100%; min-height: 80px; }
        .ai-response { background: #e0f0ff; padding: 10px; border-radius: 6px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="gymai-box">
        <h2>GymAnalyticsAI - Admin AI Assistant</h2>
        <form method="POST">
            <label for="admin_prompt">Ask GymAnalyticsAI for analytics, churn prediction, summaries, etc.:</label>
            <textarea name="admin_prompt" id="admin_prompt" required placeholder="e.g., Predict user churn rate for the last 6 months."></textarea>
            <button type="submit">Ask GymAnalyticsAI</button>
        </form>
        <?php if (!empty($aiResponse)) { echo "<div class='ai-response'><strong>GymAnalyticsAI:</strong> " . nl2br(htmlspecialchars($aiResponse)) . "</div>"; } ?>
        <br><a href="../">Back to Admin Dashboard</a>
    </div>
</body>
</html> 