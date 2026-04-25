
document.addEventListener("DOMContentLoaded", () => {
   
    const deleteLinks = document.querySelectorAll(".supprimer-btn");
    deleteLinks.forEach(link => {
        link.addEventListener("click", (e) => {
            if (!confirm("Voulez-vous vraiment supprimer cette tâche ?")) {
                e.preventDefault(); 
            }
        });
    });

    const checkboxes = document.querySelectorAll("input[type='checkbox']");
    checkboxes.forEach(chk => {
        chk.addEventListener("change", () => {
            const li = chk.closest("li");
            if (chk.checked) {
                li.classList.add("completed");
            } else {
                li.classList.remove("completed");
            }
        });
    });
});
