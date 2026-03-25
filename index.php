<!DOCTYPE html>
<html>
<head>
<title>BODMAS Train 🚆</title>

<style>
body {
    font-family: Arial;
    background: #eef;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container { text-align: center; }
.screen { display: none; }
.active { display: block; }

.train { margin: 30px; font-size: 24px; }

.box {
    display: inline-block;
    padding: 10px 15px;
    margin: 5px;
    border: 2px solid black;
    border-radius: 8px;
    background: white;
}

.operator { cursor: pointer; }
.high { background: #ff9999; }
.low { background: #99ccff; }
.bracket { background: #90ee90; }

button { padding: 10px 20px; margin: 10px; }
input { padding: 8px; }

#message { margin: 15px; }
</style>
</head>

<body>

<div class="container">

<!-- WELCOME -->
<div id="welcome" class="screen active">
<h1>🚆 WELCOME TO TRAIN GAME</h1>
<input type="text" id="playerName" placeholder="Enter Name">
<br>
<button onclick="goToInstructions()">Next</button>
</div>

<!-- RULES -->
<div id="instructions" class="screen">
<h2><b>B</b> Brackets &nbsp; <b>O</b> Orders &nbsp; <b>D</b> Division &nbsp; <b>M</b> Multiplication &nbsp; <b>A</b> Addition &nbsp; <b>S</b> Subtraction</h2>

<p>1. Brackets have highest priority.</p>
<p>2. Division & Multiplication > Addition & Subtraction.</p>
<p>3. Same priority → LEFT to RIGHT.</p>

<button onclick="goToLevels()">Start</button>
</div>

<!-- LEVELS -->
<div id="levels" class="screen">
<h2>Select Level</h2>
<button onclick="startGame('easy')">Easy</button>
<button onclick="startGame('medium')">Intermediate</button>
<button onclick="startGame('hard')">Advanced</button>
<button onclick="startGame('master')">Master</button>
</div>

<!-- GAME -->
<div id="game" class="screen">
<h3 id="playerDisplay"></h3>
<div id="train" class="train"></div>
<div id="message"></div>
<div id="score"></div>
</div>

</div>

<script>

let playerName="", score=0, current=0, maxQuestions=3;
let expression=[], questions=[];
let startTime, penalties=0, currentLevel="";

// NAVIGATION
function showScreen(id){
    document.querySelectorAll(".screen").forEach(s=>s.classList.remove("active"));
    document.getElementById(id).classList.add("active");
}

function goToInstructions(){
    playerName=document.getElementById("playerName").value;
    if(playerName==""){ alert("Enter name"); return;}
    showScreen("instructions");
}

function goToLevels(){ showScreen("levels"); }

// START GAME
function startGame(level){

currentLevel=level;
penalties=0;
startTime=new Date();

if(level=="easy"){
questions=[["4","+","2","*","3"],["8","+","6","/","2"],["5","+","5","*","2"]];
}
if(level=="medium"){
questions=[["(","2","+","3",")","*","4"],["10","-","(","4","+","1",")"],["(","6","/","2",")","+","3"]];
}
if(level=="hard"){
questions=[["(","2","+","3",")","*","(","4","+","1",")"],["20","/","(","5","-","1",")"],["(","8","/","2",")","+","(","3","*","2",")"]];
}
if(level=="master"){
questions=[["(","(","2","+","3",")","*","4",")","+","5"],["(","10","-","(","2","+","3",")",")","*","2"],["(","6","+","(","2","*","3",")",")","/","2"]];
}

score=0; current=0;

document.getElementById("playerDisplay").innerText="Player: "+playerName;
showScreen("game");
loadQuestion();
}

// LOAD QUESTION
function loadQuestion(){

if(current>=maxQuestions){
saveScore();
alert("Level Complete!");
showScreen("levels");
return;
}

expression=[...questions[current]];
displayTrain();
}

// DISPLAY
function displayTrain(){
let train=document.getElementById("train");
train.innerHTML="";

expression.forEach((item,index)=>{
let span=document.createElement("span");
span.classList.add("box");

if(["+","-","*","/","(",")"].includes(item)){
span.classList.add("operator");

if(item=="("||item==")") span.classList.add("bracket");
else if(item=="*"||item=="/") span.classList.add("high");
else span.classList.add("low");

span.onclick=()=>handleClick(index);
}

span.innerText=item;
train.appendChild(span);
});
}

// BODMAS LOGIC
function getCorrectIndex(){

let open=expression.indexOf("(");
if(open!=-1){
let close=expression.indexOf(")");
for(let i=open+1;i<close;i++){
if(expression[i]=="*"||expression[i]=="/") return i;
}
for(let i=open+1;i<close;i++){
if(expression[i]=="+"||expression[i]=="-") return i;
}
}

for(let i=0;i<expression.length;i++){
if(expression[i]=="*"||expression[i]=="/") return i;
}

for(let i=0;i<expression.length;i++){
if(expression[i]=="+"||expression[i]=="-") return i;
}
}

// CLICK
function handleClick(index){

let correct=getCorrectIndex();

if(index==correct){
solve(index);
score+=10;
document.getElementById("message").innerHTML="✅ Correct!";
}else{
score-=5;
penalties++;
showHint();
}

document.getElementById("score").innerText="Score: "+score;
displayTrain();

if(expression.length==1){
document.getElementById("message").innerHTML="🎉 Answer: "+expression[0];
current++;
setTimeout(loadQuestion,1500);
}
}

// SOLVE
function solve(index){

let a=parseInt(expression[index-1]);
let op=expression[index];
let b=parseInt(expression[index+1]);

let r=0;
if(op=="*") r=a*b;
if(op=="/") r=a/b;
if(op=="+") r=a+b;
if(op=="-") r=a-b;

expression.splice(index-1,3,r.toString());

let open=expression.indexOf("(");
let close=expression.indexOf(")");

if(open!=-1 && close!=-1 && close-open==2){
expression.splice(close,1);
expression.splice(open,1);
}
}

// HINT
function showHint(){
if(expression.includes("(")) msg="Solve brackets first";
else if(expression.includes("*")||expression.includes("/")) msg="Multiply/Divide first (L→R)";
else msg="Add/Subtract (L→R)";
document.getElementById("message").innerHTML="❌ "+msg;
}

// SAVE DATA
function saveScore(){

    let end = new Date();
    let timeTaken = Math.floor((end - startTime) / 1000);

    fetch("save_score.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `name=${encodeURIComponent(playerName)}&level=${encodeURIComponent(currentLevel)}&score=${score}&time=${timeTaken}&penalties=${penalties}`
    })
    .then(res => res.text())
    .then(data => {
        console.log("Server Response:", data);
    })
    .catch(err => {
        console.error("Fetch Error:", err);
    });
}

</script>

</body>
</html>