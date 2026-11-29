$(document).ready(function () {
    $(document).on("click", "#editProfileBtn", function (e) {
        e.preventDefault();

        const editUrl = $(this).data("url");

        if (!editUrl) {
            console.error("Profile edit URL is missing.");
            return;
        }

        Swal.fire({
            title: "Edit Your Profile?",
            text: "Would you like to update your account information?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Edit Profile",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#c99b42",
            cancelButtonColor: "#64748b",
            reverseButtons: true,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = editUrl;
            }
        });
    });
});
