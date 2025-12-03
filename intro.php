<?php
// ===============================================
// 1. PHP Variables for easy editing
// ===============================================

// This is where you put the title of your course
$course_title = "Introduction to PHP and Web Basics";

// This is your course description


// Get the embed link from YouTube (Right-click video -> Copy Embed Code)
// You only need the URL part from the 'src' attribute inside the <iframe> tag.
// Example: 
$youtube_embed_url = "https://www.youtube.com/embed/dQw4w9WgXcQ"; 
?>


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course_title; ?></title>
    
    <!-- ===============================================
    // 2. Simple CSS for basic styling 
    // This makes the page look slightly better and centers the video.
    // =============================================== -->
    <style>
        body {
            background-image: url('img.gif');
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #ffffffff;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            overflow: hidden;
            margin: 20px 0;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .desc-txt{
            color:white;
        }
        .quiz-question {
            color: #ffffffff;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ffffffff;
            border-radius: 4px;
        }
        .result-message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 4px;
            display: none; /* Hide until quiz is submitted */
        }
        .correct {
            background-color: #d4edda;
            color: #155724;
        }
        .incorrect {
            background-color: #f8d7da;
            color: #721c24;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Course Title -->
        <h1><?php echo $course_title; ?></h1>

        <!-- Course Description -->
        <h2>Course Description</h2>
        <p class="desc-txt">Welcome to your first web development course! In this lesson, we will cover the basic structure of a PHP page, how to embed videos, and introduce the concept of client-side quizzes. This entire page uses very simple HTML, CSS, JavaScript, and a tiny bit of PHP.</p>

        <!-- ===============================================
        // 3. Embedded YouTube Video 
        // We use the variable from the PHP section above.
        // =============================================== -->
        <h2>Course Video Lesson</h2>
        <div class="video-container">
            <!-- IMPORTANT: Replace the 'src' value with your $youtube_embed_url variable -->
            <iframe 
                src="<?php echo $youtube_embed_url; ?>" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen
                title="Course Video">
            </iframe>
        </div>

        <!-- ===============================================
        // 4. Simple Quiz (HTML Form and JavaScript)
        // =============================================== -->
        <h2>Final Quiz: Test Your Knowledge</h2>
        
        <form id="quizForm" onsubmit="return submitQuiz(event)">
            
            <!-- Question 1 -->
            <div class="quiz-question">
                <p><strong>1. What does PHP stand for?</strong></p>
                <label><input type="radio" name="q1" value="a"> Personal Home Page</label><br>
                <label><input type="radio" name="q1" value="b"> Hypertext Preprocessor</label><br>
                <label><input type="radio" name="q1" value="c"> Programming Hyper Protocol</label><br>
            </div>

            <!-- Question 2 -->
            <div class="quiz-question">
                <p><strong>2. The HTML tag for embedding a YouTube video is:</strong></p>
                <label><input type="radio" name="q2" value="a"> &lt;video&gt;</label><br>
                <label><input type="radio" name="q2" value="b"> &lt;embed&gt;</label><br>
                <label><input type="radio" name="q2" value="c"> &lt;iframe&gt;</label><br>
            </div>

            <!-- Question 3 -->
            <div class="quiz-question">
                <p><strong>3. Which language is typically used for client-side quiz logic?</strong></p>
                <label><input type="radio" name="q3" value="a"> PHP</label><br>
                <label><input type="radio" name="q3" value="b"> SQL</label><br>
                <label><input type="radio" name="q3" value="c"> JavaScript</label><br>
            </div>

            <input type="submit" value="Submit Quiz">
        </form>

        <!-- Result Display Area -->
        <div id="results" class="result-message"></div>

    </div>

    <!-- ===============================================
    // 5. Simple JavaScript for Quiz Scoring
    // =============================================== -->
    <script>
        // Define the correct answers for the quiz questions
        const CORRECT_ANSWERS = {
            q1: 'b', // Hypertext Preprocessor
            q2: 'c', // <iframe>
            q3: 'c'  // JavaScript
        };

        function submitQuiz(event) {
            // Stop the form from trying to submit to a server (which we don't need for this simple quiz)
            event.preventDefault(); 

            let score = 0;
            const form = document.getElementById('quizForm');
            const totalQuestions = Object.keys(CORRECT_ANSWERS).length;
            let allAnswered = true;

            // Loop through each question name (q1, q2, q3)
            for (const question in CORRECT_ANSWERS) {
                // Get the value of the selected radio button for this question
                const userAnswer = form.elements[question].value;

                // Check if the user answered the question
                if (!userAnswer) {
                    allAnswered = false;
                    break; 
                }

                // Check if the user's answer is correct
                if (userAnswer === CORRECT_ANSWERS[question]) {
                    score++;
                }
            }

            const resultsDiv = document.getElementById('results');

            if (!allAnswered) {
                resultsDiv.className = 'result-message incorrect';
                resultsDiv.innerHTML = "<strong>Error:</strong> Please answer all the questions before submitting.";
            } else {
                const percentage = (score / totalQuestions) * 100;

                let message = `You scored ${score} out of ${totalQuestions}! (${percentage.toFixed(0)}%)`;
                
                // Set style and final message based on the score
                if (score === totalQuestions) {
                    resultsDiv.className = 'result-message correct';
                    message = `🎉 Excellent! You got all ${score} questions correct!`;
                } else if (score >= totalQuestions / 2) {
                    resultsDiv.className = 'result-message correct';
                    message = `👍 Good job! You scored ${score} out of ${totalQuestions}.`;
                } else {
                    resultsDiv.className = 'result-message incorrect';
                    message = `Keep practicing! You scored ${score} out of ${totalQuestions}. Review the video and try again.`;
                }
                
                resultsDiv.innerHTML = message;
            }

            // Show the results div
            resultsDiv.style.display = 'block';

            // Return false to ensure the form submission is cancelled
            return false;
        }
    </script>
</body>
</html>