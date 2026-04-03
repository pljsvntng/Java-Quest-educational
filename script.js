// assets/js/script.js

let countdownInterval;
const timeLimit = 15;
let timeLeft = timeLimit;
let isAnswering = false;

document.addEventListener("DOMContentLoaded", loadQuestion);

function loadQuestion() {
  isAnswering = false;

  // Re-enable buttons and reset their look
  ["btn-a", "btn-b", "btn-c", "btn-d"].forEach((id) => {
    let btn = document.getElementById(id);
    if (btn) {
      btn.disabled = false;
      btn.style.opacity = "1";
      btn.style.cursor = "pointer";
    }
  });

  fetch("fetch_question.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.status === "success") {
        // Update HUD (Removed the extra text to fix the duplication bug)
        document.getElementById("level-display").innerText = data.level;
        document.getElementById("score-display").innerText = data.score;

        // Render hearts based on lives remaining
        document.getElementById("lives-display").innerText = "❤️".repeat(
          data.lives,
        );

        // Update Question & Buttons
        document.getElementById("question-text").innerText =
          data.question.question_text;
        document.getElementById("btn-a").innerText =
          "A. " + data.question.choice_a;
        document.getElementById("btn-b").innerText =
          "B. " + data.question.choice_b;
        document.getElementById("btn-c").innerText =
          "C. " + data.question.choice_c;
        document.getElementById("btn-d").innerText =
          "D. " + data.question.choice_d;

        document.getElementById("feedback-msg").innerText = "";
        startTimer();
      } else if (data.status === "complete") {
        clearInterval(countdownInterval);
        document.getElementById("quiz-area").innerHTML =
          `<h2 style="color: #ffd700; font-size: 2.5rem; text-shadow: 2px 2px #000;">🏆 ${data.message} 🏆</h2>`;
        document.querySelector(".timer-container").style.display = "none";
        document.getElementById("timer-display").style.display = "none";
      }
    })
    .catch((err) => console.error("Error fetching question:", err));
}

function startTimer() {
  clearInterval(countdownInterval);
  timeLeft = timeLimit;

  const timerDisplay = document.getElementById("timer-display");

  if (timerDisplay) {
    timerDisplay.classList.remove("warning");
    timerDisplay.innerText = "Time: " + timeLeft + "s";
  }

  countdownInterval = setInterval(() => {
    timeLeft--;
    if (timerDisplay) {
      timerDisplay.innerText = "Time: " + timeLeft + "s";
      if (timeLeft <= 5) timerDisplay.classList.add("warning");
    }

    if (timeLeft <= 0) {
      clearInterval(countdownInterval);
      handleTimeOut();
    }
  }, 1000);
}

function handleTimeOut() {
  let feedback = document.getElementById("feedback-msg");
  feedback.style.color = "#F44336";
  feedback.innerText = "⏰ Time's up!";
  submitAnswer("timeout");
}

function submitAnswer(choice) {
  if (isAnswering) return;
  isAnswering = true;

  clearInterval(countdownInterval);

  // Disable buttons so they look unclickable
  ["btn-a", "btn-b", "btn-c", "btn-d"].forEach((id) => {
    let btn = document.getElementById(id);
    if (btn) {
      btn.disabled = true;
      btn.style.opacity = "0.6";
      btn.style.cursor = "not-allowed";
    }
  });

  let formData = new FormData();
  formData.append("answer", choice);

  fetch("save_progress.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      let feedback = document.getElementById("feedback-msg");

      // Handle Game Over Scenario
      if (data.game_over) {
        document.getElementById("quiz-area").innerHTML = `
                <h2 style="color: #F44336; font-size: 3rem; text-shadow: 3px 3px #000; margin-bottom: 10px;">💀 GAME OVER 💀</h2>
                <p style="margin-bottom: 20px; font-size: 1.5rem; color: #cc99ff;">You ran out of lives! Your progress has been reset.</p>
                <button class="btn btn-full" style="background: #9933FF;" onclick="window.location.href='dashboard.php'">Return to Camp</button>
            `;
        const timerDisplay = document.getElementById("timer-display");
        if (timerDisplay) timerDisplay.style.display = "none";
        document.getElementById("lives-display").innerText = "💔💔💔";
        return; // Stop execution
      }

      // Normal Gameplay Feedback
      if (data.correct) {
        feedback.style.color = "#10b981";
        feedback.innerText = "🌟 Correct! +10 Points";
      } else {
        feedback.style.color = "#F44336";
        if (choice !== "timeout") {
          feedback.innerText = "❌ Wrong answer! You lost a life.";
        }
        document.getElementById("lives-display").innerText =
          "❤️".repeat(data.lives) + "💔".repeat(3 - data.lives);
      }

      // Wait 1.5 seconds, then load the next question
      setTimeout(loadQuestion, 1500);
    })
    .catch((err) => console.error("Error submitting answer:", err));
}
