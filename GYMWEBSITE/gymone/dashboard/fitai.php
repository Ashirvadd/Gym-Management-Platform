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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['user_prompt'])) {
    $userPrompt = $_POST['user_prompt'];
    $aiResponse = callGroqAI($userPrompt);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>FitAI - Your Fitness Assistant</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <style>
        .fitai-box { max-width: 600px; margin: 40px auto; padding: 20px; background: #f8f8f8; border-radius: 8px; }
        textarea { width: 100%; min-height: 80px; }
        .ai-response { background: #e0ffe0; padding: 10px; border-radius: 6px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="fitai-box">
        <h2>FitAI - Your Fitness Assistant</h2>
        <form method="POST">
            <label for="user_prompt">Ask FitAI for a diet, workout, instrument, or any fitness suggestion:</label>
            <textarea name="user_prompt" id="user_prompt" required placeholder="e.g., Suggest a weekly workout plan for a beginner."></textarea>
            <button type="submit">Ask FitAI</button>
        </form>
        <?php if (!empty($aiResponse)) { echo "<div class='ai-response'><strong>FitAI:</strong> " . nl2br(htmlspecialchars($aiResponse)) . "</div>"; } ?>
        <br><a href="../dashboard/">Back to Dashboard</a>
    </div>
</body>
</html> 