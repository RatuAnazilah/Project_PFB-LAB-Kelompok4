document.addEventListener("DOMContentLoaded", function() {
    const addBrandBtn = document.getElementById("add-brand-btn");
    const addBrandPopup = document.getElementById("add-brand-popup");
    const editBrandPopup = document.getElementById("edit-brand-popup");
    const cancelAddBtn = document.getElementById("cancel-add-btn");
    const cancelEditBtn = document.getElementById("cancel-edit-btn");
    const editButtons = document.querySelectorAll(".edit-btn");

    const editBrandId = document.getElementById("edit-brand-id");
    const editBrandName = document.getElementById("edit-brand-name");
    const editBrandOrigin = document.getElementById("edit-brand-origin");

    function openPopup(popup){
        popup.style.display = "flex";
    }

    function closePopup(popup){
        popup.style.display = "none";
        popup.querySelectorAll(".error-msg").forEach(function(span){
            span.textContent = "";
        });
        popup.querySelector("form").reset();
    }

    addBrandBtn.addEventListener("click", function(){
        openPopup(addBrandPopup);
    });

    editButtons.forEach(function(button){
        button.addEventListener("click", function(){
            editBrandId.value = button.getAttribute("data-id");
            editBrandName.value = button.getAttribute("data-name");
            editBrandOrigin.value = button.getAttribute("data-origin");
            openPopup(editBrandPopup);
        });
    });

    cancelAddBtn.addEventListener("click", function(){
        closePopup(addBrandPopup);
    });

    cancelEditBtn.addEventListener("click", function(){
        closePopup(editBrandPopup);
    });

    window.addEventListener("click", function(e){
        if(e.target === addBrandPopup){
            closePopup(addBrandPopup);
        }
        if(e.target === editBrandPopup){
            closePopup(editBrandPopup);
        }
    });

    document.addEventListener("keydown", function(e){
        if(e.key === "Escape"){
            closePopup(addBrandPopup);
            closePopup(editBrandPopup);
        }
    });
})
