document.addEventListener("DOMContentLoaded", function () {

    // Confirm before deleting a post or comment
    const deleteForms = document.querySelectorAll(".delete-form");

    deleteForms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const confirmed = confirm("Are you sure you want to delete this item?");

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    // Validate forms before submission
    const forms = document.querySelectorAll(".validate-form");

    forms.forEach(function (form) {
        form.addEventListener("submit", function (event) {

            const inputs = form.querySelectorAll("[required]");

            for (let input of inputs) {
                if (input.value.trim() === "") {
                    alert("Please fill in all required fields.");
                    input.focus();
                    event.preventDefault();
                    return;
                }
            }
        });
    });

    // Show a welcome message on dashboard
    const welcomeMessage = document.querySelector("#welcome-message");

    if (welcomeMessage) {
        console.log("Welcome to Mini Blog!");
    }

});
