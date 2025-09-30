

window.onload = () => {
    const title = document.querySelector(".title");
    const hour = new Date().getHours();
    console.log(hour);
    
    if (hour >= 6 && hour < 18) {
        title.textContent = "Bonjour ";
    } else {
        title.textContent = "Bonsoir ";
    }
    
    const savedMode = localStorage.getItem("mode");
    if (savedMode === "dark") {
        document.body.classList.add("dark-mode");
    }
}


function toggleMode() {
    document.body.classList.toggle("dark-mode");
    const isDark = document.body.classList.contains("dark-mode");
    localStorage.setItem("mode", isDark ? "dark" : "light");
}