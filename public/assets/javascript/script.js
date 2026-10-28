const menuIcon = document.querySelector("#mobileMenuBar");
const navigation = document.querySelector("#navigation");
const userDropdown = document.querySelector("#userDropdown");

menuIcon.addEventListener("click", () => {
    navigation.classList.toggle("active");
    userDropdown.classList.toggle("active");
});