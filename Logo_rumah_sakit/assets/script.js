// ======================================================
// NeoSantara Medika HIS Splash Engine
// Premium Version
// ======================================================

const bar = document.getElementById("bar");
const percent = document.getElementById("percent");
const status = document.getElementById("status");

const statusList = [
    "Initializing Secure Environment",
    "Checking System Integrity",
    "Connecting Hospital Server",
    "Verifying User Authentication",
    "Loading Doctor Schedule",
    "Loading Patient Database",
    "Loading Pharmacy Module",
    "Loading Laboratory Module",
    "Loading Radiology Module",
    "Synchronizing Medical Records",
    "Encrypting Patient Data",
    "Checking Network Security",
    "Preparing Dashboard",
    "Launching Hospital Information System"
];

let progress = 0;

const loading = setInterval(() => {

    progress++;

    bar.style.width = progress + "%";
    percent.innerHTML = progress + "%";

    if(progress <= 7){
        status.innerHTML = statusList[0];
    }
    else if(progress <= 14){
        status.innerHTML = statusList[1];
    }
    else if(progress <= 21){
        status.innerHTML = statusList[2];
    }
    else if(progress <= 28){
        status.innerHTML = statusList[3];
    }
    else if(progress <= 35){
        status.innerHTML = statusList[4];
    }
    else if(progress <= 42){
        status.innerHTML = statusList[5];
    }
    else if(progress <= 50){
        status.innerHTML = statusList[6];
    }
    else if(progress <= 58){
        status.innerHTML = statusList[7];
    }
    else if(progress <= 66){
        status.innerHTML = statusList[8];
    }
    else if(progress <= 74){
        status.innerHTML = statusList[9];
    }
    else if(progress <= 82){
        status.innerHTML = statusList[10];
    }
    else if(progress <= 90){
        status.innerHTML = statusList[11];
    }
    else if(progress <= 98){
        status.innerHTML = statusList[12];
    }
    else{
        status.innerHTML = statusList[13];
    }

    if(progress >= 100){

        clearInterval(loading);

        document.body.classList.add("fade-out");

        setTimeout(()=>{

            window.location.href="dashboard.php";

        },900);

    }

},45);


// ======================================================
// DIGITAL CLOCK
// ======================================================

function updateClock(){

    let now = new Date();

    let h = String(now.getHours()).padStart(2,'0');
    let m = String(now.getMinutes()).padStart(2,'0');
    let s = String(now.getSeconds()).padStart(2,'0');

    const clock = document.getElementById("clock");

    if(clock){
        clock.innerHTML = `${h}:${m}:${s}`;
    }

}

setInterval(updateClock,1000);
updateClock();


// ======================================================
// RANDOM GLOW EFFECT
// ======================================================

setInterval(()=>{

    const logo=document.querySelector(".logo");

    logo.style.transform="scale(1.03)";

    setTimeout(()=>{

        logo.style.transform="scale(1)";

    },300);

},4000);


// ======================================================
// PARTICLE GENERATOR
// ======================================================

const particleContainer=document.querySelector(".particles");

if(particleContainer){

setInterval(()=>{

    let p=document.createElement("span");

    p.style.left=Math.random()*100+"%";

    p.style.animationDuration=(10+Math.random()*10)+"s";

    p.style.width=(2+Math.random()*5)+"px";

    p.style.height=p.style.width;

    particleContainer.appendChild(p);

    setTimeout(()=>{

        p.remove();

    },20000);

},700);
let progress = 0;

const bar = document.getElementById("bar");
const percent = document.getElementById("percent");
const status = document.getElementById("status");

const statusList = [
    "Initializing Secure Environment...",
    "Connecting Hospital Database...",
    "Loading Patient Records...",
    "Preparing Dashboard...",
    "Welcome to NeoSantara Medika"
];

let i = 0;

const loading = setInterval(() => {

    progress++;

    bar.style.width = progress + "%";
    percent.innerHTML = progress + "%";

    if(progress % 20 === 0 && i < statusList.length-1){
        i++;
        status.innerHTML = statusList[i];
    }

    if(progress >= 100){

        clearInterval(loading);

        document.body.style.opacity = "0";
        document.body.style.transition = "1s";

        setTimeout(function(){

            window.location.href = "ARS.php";

        },1000);

    }

},40);
}