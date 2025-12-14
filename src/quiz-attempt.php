<?php
// MOCK DATA: Quiz Content
$quiz_title = "Quiz: Match the Sounds";
$total_questions = 10;
$current_question_num = 3;

// Simulated current question data
$question = [
    "id" => 3,
    "text" => "Which of the following letters represents the sound 'Baa'?",
    "type" => "single_choice",
    "options" => [
        ["id" => "A", "label" => "Alif (ا)"],
        ["id" => "B", "label" => "Baa (ب)"], // Correct
        ["id" => "C", "label" => "Taa (ت)"],
        ["id" => "D", "label" => "Jim (ج)"]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attempt Quiz - Hikmah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --bg-cream: #FFF9F5;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- Minimal Header --- */
        .quiz-header {
            background: white;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid #e0e0e0;
        }
        .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-green);
            text-decoration: none;
        }

        /* --- Main Layout --- */
        .quiz-container {
            flex-grow: 1;
            padding: 40px 0;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        /* Question Card */
        .question-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
        }

        .question-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-navy);
            margin-bottom: 30px;
        }

        /* Custom Radio Options */
        .option-label {
            display: block;
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .option-label:hover {
            background-color: #fafafa;
            border-color: #ddd;
        }
        
        /* Hide actual radio button */
        .option-input { display: none; }
        
        /* Selected State Logic */
        .option-input:checked + .option-label {
            border-color: var(--primary-green);
            background-color: #e8f5e9;
            color: #0f5132;
            font-weight: 600;
        }
        /* Checkmark icon for selected */
        .option-input:checked + .option-label::after {
            content: '\f00c';
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-green);
        }

        /* --- Sidebar (Timer & Palette) --- */
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .timer-box {
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            color: var(--dark-navy);
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        /* Question Grid Palette */
        .question-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }
        .grid-item {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
        }
        .grid-item.default { background: #f0f0f0; color: #555; }
        .grid-item.current { background: var(--dark-navy); color: white; }
        .grid-item.answered { background: var(--primary-green); color: white; }
        .grid-item.flagged { background: #ffc107; color: #fff; }

        /* Footer Controls */
        .footer-controls {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        @media(max-width: 992px) {
            .quiz-layout { flex-direction: column-reverse; }
            .sidebar-col { margin-bottom: 20px; }
        }
    </style>
</head>
<body>

    <header class="quiz-header">
        <div class="d-flex align-items-center">
            <a href="#" class="brand-logo"><i class="fas fa-h-square me-2"></i>Hikmah</a>
            <div class="ms-4 border-start ps-3 d-none d-sm-block text-muted">
                <span class="fw-bold text-dark"><?php echo $quiz_title; ?></span>
            </div>
        </div>
        <button class="btn btn-outline-danger btn-sm fw-bold" onclick="confirm('Are you sure you want to quit?')">
            <i class="fas fa-times me-2"></i> Quit Quiz
        </button>
    </header>

    <div class="container quiz-container">
        <div class="row quiz-layout">
            
            <div class="col-lg-8">
                <div class="question-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted small fw-bold">Question <?php echo $current_question_num; ?> of <?php echo $total_questions; ?></span>
                        <button class="btn btn-link text-muted p-0 text-decoration-none small"><i class="far fa-flag me-1"></i> Flag for Review</button>
                    </div>
                    <div class="progress mb-4" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 30%"></div>
                    </div>

                    <h4 class="question-text"><?php echo $question['text']; ?></h4>

                    <form>
                        <?php foreach($question['options'] as $opt): ?>
                        <div class="option-group">
                            <input type="radio" name="quiz_option" id="opt_<?php echo $opt['id']; ?>" class="option-input">
                            <label for="opt_<?php echo $opt['id']; ?>" class="option-label">
                                <span class="fw-bold me-2"><?php echo $opt['id']; ?>.</span> <?php echo $opt['label']; ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </form>

                    <div class="footer-controls">
                        <button class="btn btn-outline-secondary px-4 fw-bold">Previous</button>
                        <button class="btn btn-success px-5 fw-bold">Next Question <i class="fas fa-arrow-right ms-2"></i></button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 sidebar-col">
                
                <div class="info-card">
                    <h6 class="text-muted text-center small fw-bold text-uppercase mb-2">Time Remaining</h6>
                    <div class="timer-box">
                        <i class="far fa-clock me-2 text-primary"></i> 14:25
                    </div>
                </div>

                <div class="info-card">
                    <h6 class="text-muted small fw-bold text-uppercase mb-3">Question Palette</h6>
                    <div class="question-grid">
                        <a href="#" class="grid-item answered">1</a>
                        <a href="#" class="grid-item answered">2</a>
                        <a href="#" class="grid-item current">3</a>
                        <a href="#" class="grid-item default">4</a>
                        <a href="#" class="grid-item flagged">5</a> <a href="#" class="grid-item default">6</a>
                        <a href="#" class="grid-item default">7</a>
                        <a href="#" class="grid-item default">8</a>
                        <a href="#" class="grid-item default">9</a>
                        <a href="#" class="grid-item default">10</a>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between text-muted small mb-1">
                            <span><i class="fas fa-square text-success me-1"></i> Answered</span>
                            <span><i class="fas fa-square text-warning me-1"></i> Flagged</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small">
                            <span><i class="fas fa-square text-dark me-1"></i> Current</span>
                            <span><i class="fas fa-square" style="color:#f0f0f0;"></i> Unseen</span>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 mt-4 fw-bold">Submit Quiz</button>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>