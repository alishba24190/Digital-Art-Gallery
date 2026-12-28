
document.addEventListener("DOMContentLoaded", function() {

    // Artwork image preview
    const fileInput = document.getElementById("artFile");
    const preview = document.getElementById("imagePreview");

    if(fileInput && preview) {

        fileInput.addEventListener("change", function() {

            const file = this.files[0];

            if(!file) {
                preview.style.display = "none";
                return;
            }

            if(!file.type.startsWith("image/")) {
                alert("Please select an image file.");
                this.value = "";
                return;
            }

            if(file.size > 5 * 1024 * 1024) {
                alert("Image size must be less than 5 MB.");
                this.value = "";
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = "block";

        });

    }

    // Registration password validation
    const registerForm = document.querySelector(
        'form:has(input[name="username"])'
    );

    if(registerForm) {

        registerForm.addEventListener("submit", function(event) {

            const password = registerForm.querySelector(
                'input[name="password"]'
            );

            if(password && password.value.length < 8) {

                event.preventDefault();

                alert("Password must contain at least 8 characters.");

            }

        });

    }

});
