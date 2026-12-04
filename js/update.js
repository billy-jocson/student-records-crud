function startEdit(id) {
    const student = typeof students !== "undefined"
        ? students.find((s) => Number(s.id) === Number(id))
        : null;

    if (!student) return;

    document.getElementById("student-id").value = student.id;
    document.getElementById("name").value = student.name;
    document.getElementById("course").value = student.course;
    document.getElementById("year").value = student.year_level;

    document.getElementById("save-btn").textContent = "Update Student";
    document.getElementById("cancel-btn").hidden = false;
}

function resetEditForm() {
    document.getElementById("student-form").reset();
    document.getElementById("student-id").value = "";
    document.getElementById("save-btn").textContent = "Add Student";
    document.getElementById("cancel-btn").hidden = true;
}

async function updateStudent(id, data) {
    try {
        const result = await apiRequest("update.php", "PUT", {
            id: Number(id),
            name: data.name,
            course: data.course,
            year_level: Number(data.year_level)
        });

        if (result.success) {
            resetEditForm();
            if (typeof loadStudents === "function") {
                await loadStudents();
            } else if (typeof renderTable === "function") {
                renderTable();
            }
        } else {
            alert(result.message || "Failed to update student.");
        }
    } catch (error) {
        console.error("Update error:", error);
        alert("An error occurred while updating the student.");
    }
}

document.getElementById("cancel-btn").addEventListener("click", () => {
    resetEditForm();
});