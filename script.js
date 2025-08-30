const words = [
    "Computer Science Student",
    "Web Developer",
    "Designer",
    "Blender/Unity Editor",
    "Problem Solver"
];
let wordIndex = 0;
let letterIndex = 0;
let currentWord = "";
let isDeleting = false;
const typedSpan = document.getElementById("typed");

function type() {
    const fullWord = words[wordIndex];

    if (isDeleting) {
        currentWord = fullWord.substring(0, letterIndex--);
    } else {
        currentWord = fullWord.substring(0, letterIndex++);
    }

    typedSpan.textContent = currentWord;

    if (!isDeleting && letterIndex > fullWord.length) {
        isDeleting = true;
        setTimeout(type, 1000); // pause before deleting
    } else if (isDeleting && letterIndex === 0) {
        isDeleting = false;
        wordIndex = (wordIndex + 1) % words.length;
        setTimeout(type, 500); // pause before typing new word
    } else {
        setTimeout(type, isDeleting ? 80 : 120);
    }
}

type();

const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll("nav a");

window.addEventListener("scroll", () => {
  let current = "";
  sections.forEach(section => {
    const sectionTop = section.offsetTop - 80;
    if (window.scrollY >= sectionTop) {
      current = section.getAttribute("id");
    }
  });
  navLinks.forEach(link => {
    link.classList.remove("active");
    if (link.getAttribute("href") === "#" + current) {
      link.classList.add("active");
    }
  });
});