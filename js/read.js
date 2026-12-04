// Member 3: Read feature
let students = [];

async function renderTable(search = "") {
  const tbody = document.querySelector("#student-table tbody");

  try {
    const query = search ? "?search=" + encodeURIComponent(search) : "";
    const result = await apiRequest("read.php" + query);

    if (!result.success) {
      alert(result.message || "Could not load students.");
      return;
    }
    students = result.data;
  } catch (error) {
    console.error(error);
    alert("Could not reach the server.");
    return;
  }

  tbody.replaceChildren();

  if (students.length === 0) {
    const row = document.createElement("tr");
    const cell = document.createElement("td");
    cell.colSpan = 4;
    cell.textContent = "No records yet";
    row.appendChild(cell);
    tbody.appendChild(row);
    return;
  }

  students.forEach((student) => {
    const row = document.createElement("tr");

    [student.name, student.course, student.year_level].forEach((value) => {
      const cell = document.createElement("td");
      cell.textContent = value;
      row.appendChild(cell);
    });

    const actions = document.createElement("td");

    const editBtn = document.createElement("button");
    editBtn.type = "button";
    editBtn.textContent = "Edit";
    editBtn.addEventListener("click", () => startEdit(student.id));

    const deleteBtn = document.createElement("button");
    deleteBtn.type = "button";
    deleteBtn.className = "delete-btn";
    deleteBtn.textContent = "Delete";
    deleteBtn.addEventListener("click", () => deleteStudent(student.id));

    actions.append(editBtn, deleteBtn);
    row.appendChild(actions);
    tbody.appendChild(row);
  });
}

document.getElementById("search").addEventListener("input", (event) => {
  renderTable(event.target.value.trim());
});

renderTable();