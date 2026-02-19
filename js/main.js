/*MOBILE MENU*/

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", function () {

  navLinks.classList.toggle("active");

});


/* Close menu when link clicked */

document.querySelectorAll(".nav-links a")
  .forEach(function (link) {

    link.addEventListener("click", function () {

      navLinks.classList.remove("active");

    });

});


/*SCROLL TO PROJECTS*/

document.getElementById("viewWorkBtn")
  .addEventListener("click", function () {

    document.getElementById("projects")
      .scrollIntoView({ behavior: "smooth" });

});


/*GPA CALCULATOR*/

document.getElementById("calcBtn")
  .addEventListener("click", function () {

    let m1 = document.getElementById("mark1").value;
    let m2 = document.getElementById("mark2").value;
    let m3 = document.getElementById("mark3").value;

    if (m1 === "" || m2 === "" || m3 === "") {
      alert("Please enter all marks");
      return;
    }

    let avg = (Number(m1) + Number(m2) + Number(m3)) / 3;
    let gpa = avg / 20;

    let grade = "";

    if (gpa >= 4) grade = "Excellent";
    else if (gpa >= 3) grade = "Very Good";
    else if (gpa >= 2) grade = "Good";
    else grade = "Fail";

    document.getElementById("gpaResult").innerText =
      "GPA: " + gpa.toFixed(2) + " (" + grade + ")";

});


/*CONTACT FORM*/

document.getElementById("contactForm")
  .addEventListener("submit", function (e) {

    e.preventDefault();

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let msg = document.getElementById("message").value;

    if (name === "" || email === "" || msg === "") {
      alert("All fields are required!");
      return;
    }

    alert("Message sent successfully!");

    this.reset();

});


/* DYNAMIC YEAR */

document.getElementById("year").innerText =
  new Date().getFullYear();
