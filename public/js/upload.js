// document.addEventListener("DOMContentLoaded", () => {
//     const form = document.querySelector("#add-branch-form");

//     form.addEventListener("submit", async (e) => {
//         e.preventDefault();

//         const formData = new FormData(form);

//         try {
//             const response = await fetch('/upload-statistics', { // URL goes here
//                 method: "POST",
//                 body: formData,
//                 headers: {
//                     "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
//                 },
//             });

//             if (response.ok) {
//                 const result = await response.json();
//                 alert("File uploaded successfully!");
//                 console.log(result);
//             } else {
//                 const errorData = await response.json();
//                 alert("An error occurred while uploading the file.");
//                 console.error(errorData);
//             }
//         } catch (error) {
//             console.error("Fetch error:", error);
//             alert("An unexpected error occurred.");
//         }
//     });
// });

$(document).ready(function () {
    $("#add-branch-form").on("submit", function (e) {
        e.preventDefault();

        const form = $(this);
        const formData = new FormData(this);

        $.ajax({
            url: '/upload-statistics', // URL for the request
            type: 'POST', // HTTP method
            data: formData, // Form data
            contentType: false, // Required for FormData
            processData: false, // Required for FormData
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val(), // CSRF token
            },
            // success: function (response) {
            //     // alert(response.message);
            //     // console.log(response);
            //     if(response.success){
            //         alert(response.message)
            //     }
            success: function (response) {
                // Check if response exists and has the expected structure
                if (response && response.success) {
                    alert(response.message); // Show the success message
                } else {
                    alert("An error occurred. Please try again."); // Handle failure
                    console.log(response); // Log the response for debugging
                }
            },
            
          
            error: function (xhr) {
                alert("An error occurred while uploading the file.");
                console.error(xhr.responseJSON || xhr.responseText);
            }
        });
    });
});

