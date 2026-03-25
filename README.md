# 🚆 TRAIN BODMAS GAME

An interactive educational game that teaches **BODMAS** (Brackets, Orders, Division, Multiplication, Addition, Subtraction) - the order of mathematical operations through an engaging train-themed interface.

---

## 📖 Project Overview

**TRAIN BODMAS GAME** is a web-based learning platform designed to help students master mathematical order of operations through interactive gameplay. Players solve BODMAS equations at different difficulty levels, compete on a leaderboard, and track their progress.

The game features:
- 🎮 **Interactive gameplay** with visual train-based expression building
- 📊 **Multiple difficulty levels** (Easy, Intermediate, Advanced, Master)
- 🏆 **Leaderboard system** to track top players and scores
- ⏱️ **Time tracking** and penalty system for wrong answers
- 🎯 **Score-based progression** with immediate feedback

---

## 📚 BODMAS Rules (Game Mechanics)

The game teaches the correct order of mathematical operations:

1. **B - Brackets** → Solve expressions inside brackets first
2. **O - Orders** → Handle exponents and powers
3. **D - Division** → Division operations (left to right)
4. **M - Multiplication** → Multiplication operations (left to right)
5. **A - Addition** → Addition operations (left to right)
6. **S - Subtraction** → Subtraction operations (left to right)

**Key Rule:** When operations have the same priority, solve from **LEFT to RIGHT**.

---

## 🎮 How to Play

1. **Welcome Screen** → Enter your player name
2. **Instructions Screen** → Review BODMAS rules
3. **Level Selection** → Choose difficulty:
   - 🟢 **Easy** → Simple operations
   - 🟡 **Intermediate** → Mixed operations
   - 🟠 **Advanced** → Complex expressions with multiple operations
   - 🔴 **Master** → Challenging problems with brackets and all operations

4. **Game Screen** → Solve 3 BODMAS problems per level
5. **Leaderboard** → View rankings and compete with other players

---

## 📂 Project Structure

```
THE_TRAIN_BODMAS_GAME/
│
├── index.php           # Main game interface (HTML/CSS/JavaScript)
├── save_score.php      # Backend script to save scores to database
├── leaderboard.php     # Display top scores and player rankings
└── README.md           # Project documentation
```

### File Descriptions

#### **index.php**
- Main game application file
- Contains HTML structure for all game screens:
  - Welcome screen (player name input)
  - Instructions screen (BODMAS rules)
  - Level selection screen
  - Game screen (interactive gameplay)
- Includes inline CSS for styling
- JavaScript code handles:
  - Game logic and expression building
  - Score calculation
  - Level difficulty
  - Player interaction and validation

#### **save_score.php**
- Backend API endpoint for storing game results
- Receives POST requests with:
  - `name` - Player name
  - `level` - Difficulty level played
  - `score` - Points earned
  - `time` - Time taken to complete
  - `penalties` - Number of wrong attempts
- Inserts data into `leaderboard` table in MySQL database
- Returns success/error messages

#### **leaderboard.php**
- Displays all-time player rankings
- Shows 6 columns:
  - Name (player's name)
  - Level (difficulty completed)
  - Score (points earned)
  - Time (duration of play)
  - Penalties (wrong attempts)
  - Date (when score was achieved)
- Connects to MySQL database and fetches scores ordered by highest first

---

## 🛠️ Setup Instructions

### Prerequisites
- Web server (Apache, Nginx, etc.)
- PHP 7.0+
- MySQL 5.7+
- Modern web browser

### Installation Steps

1. **Clone/Download Repository**
   ```bash
   git clone https://github.com/yourusername/THE_TRAIN_BODMAS_GAME.git
   cd THE_TRAIN_BODMAS_GAME
   ```

2. **Create Database**
   ```sql
   CREATE DATABASE bodmas_game;
   
   CREATE TABLE leaderboard (
       id INT AUTO_INCREMENT PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       level VARCHAR(20) NOT NULL,
       score INT NOT NULL,
       time_taken INT NOT NULL,
       penalties INT NOT NULL,
       date_time DATETIME DEFAULT CURRENT_TIMESTAMP
   );
   ```

3. **Configure Database Connection**
   - Update database credentials in `save_score.php` and `leaderboard.php`:
   ```php
   $conn = new mysqli("localhost","root","","bodmas_game");
   ```
   - Replace `root` with your MySQL username
   - Change `""` to your MySQL password if needed

4. **Deploy Files**
   - Copy all files to your web server's document root
   - Ensure proper file permissions (755 for directories, 644 for files)

5. **Access the Game**
   - Open `http://localhost/THE_TRAIN_BODMAS_GAME/index.php` in your browser

---

## 🎯 Game Features

### Difficulty Levels

| Level | Difficulty | Description |
|-------|----------- |-------------|
| Easy | ⭐ | Basic operations with 2-3 numbers |
| Intermediate | ⭐⭐ | Mixed operations (+ - × ÷) |
| Advanced | ⭐⭐⭐ | Complex expressions, order matters |
| Master | ⭐⭐⭐⭐ | Brackets, all operations combined |

### Scoring System
- **Correct on first try** → Full points
- **Wrong attempts** → Penalty deduction
- **Time bonus** → Faster completion = bonus points
- **Total Score** → Points - Penalties + Time Bonus

### Visual Feedback
- 🟥 **High Priority** (Red) → Division & Multiplication
- 🟦 **Low Priority** (Blue) → Addition & Subtraction
- 🟩 **Brackets** (Green) → Highest priority expressions
- ✅ **Correct answer** → Green success message
- ❌ **Wrong answer** → Red error message

---

## 🔧 Technical Stack

| Component | Technology |
|-----------|-----------|
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 7.0+ |
| Database | MySQL |
| Server | Apache/Nginx |

---

## 📊 Database Schema

### `leaderboard` Table

```sql
Column Name    | Data Type    | Description
--------------|--------------|------------------
id             | INT (PK)     | Unique score ID
name           | VARCHAR(100) | Player name
level          | VARCHAR(20)  | Game difficulty level
score          | INT          | Total score earned
time_taken     | INT          | Seconds taken to complete
penalties      | INT          | Wrong attempts count
date_time      | DATETIME     | When score was achieved
```

---

## 🎓 Educational Benefits

✅ **Reinforces BODMAS Rules** → Students practice order of operations repeatedly
✅ **Gamified Learning** → Makes math fun and competitive
✅ **Instant Feedback** → Immediate correction of mistakes
✅ **Progress Tracking** → Leaderboard motivates improvement
✅ **Multi-Level Difficulty** → Supports learners of all levels
✅ **Timed Challenges** → Builds speed and accuracy

---

## 🚀 Future Enhancements

- [ ] Add user authentication and profiles
- [ ] Implement daily challenges and achievements
- [ ] Add hints and tutorial mode
- [ ] Support for negative numbers and fractions
- [ ] Mobile-responsive design improvements
- [ ] Admin dashboard for analytics
- [ ] Multiplayer competitive mode
- [ ] Export scores as PDF/CSV

---

## 📝 License

This project is open-source and available for educational use.

---

## 👨‍💻 Contributing

Contributions are welcome! To contribute:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

---

## 📧 Support

For issues, questions, or suggestions, please create an issue in the repository.

---

## 🎉 Credits

**TRAIN BODMAS GAME** - Making mathematics education interactive and engaging!

**Created for:** Students learning mathematical order of operations  
**Version:** 1.0  
**Last Updated:** March 2026
