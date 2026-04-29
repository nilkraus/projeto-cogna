const API_URL = "api/cursos.php";

const elements = {
  form: document.querySelector("#course-form"),
  formMessage: document.querySelector("#form-message"),
  coursesGrid: document.querySelector("#courses-grid"),
  statusBar: document.querySelector("#status-bar"),
  reloadButton: document.querySelector("#reload-button")
};

function setFormMessage(message, type = "") {
  elements.formMessage.textContent = message;
  elements.formMessage.className = `form-message ${type}`.trim();
}

function setStatus(message, isError = false) {
  elements.statusBar.textContent = message;
  elements.statusBar.classList.toggle("error", isError);
}

function createCourseCard(course) {
  return `
    <article class="course-card">
      <h3>${course.nome}</h3>
      <div class="course-meta">
        <span>${course.modalidade}</span>
        <span>${course.duracao}</span>
        <span>${course.area}</span>
      </div>
      <p>${course.descricao}</p>
    </article>
  `;
}

function renderCourses(courses) {
  if (!courses.length) {
    elements.coursesGrid.innerHTML = "";
    setStatus("Nenhum curso cadastrado ainda.");
    return;
  }

  elements.coursesGrid.innerHTML = courses.map(createCourseCard).join("");
  setStatus(`${courses.length} curso(s) cadastrado(s).`);
}

async function loadCourses() {
  setStatus("Carregando cursos...");

  try {
    const response = await fetch(API_URL);
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Nao foi possivel listar os cursos.");
    }

    renderCourses(result.data);
  } catch (error) {
    elements.coursesGrid.innerHTML = "";
    setStatus(error.message, true);
  }
}

async function createCourse(courseData) {
  const response = await fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(courseData)
  });

  const result = await response.json();

  if (!response.ok || !result.success) {
    throw new Error(result.message || "Nao foi possivel cadastrar o curso.");
  }

  return result.data;
}

elements.form.addEventListener("submit", async (event) => {
  event.preventDefault();
  setFormMessage("Enviando dados para a API...");

  const formData = new FormData(elements.form);
  const courseData = Object.fromEntries(formData.entries());

  try {
    await createCourse(courseData);
    elements.form.reset();
    setFormMessage("Curso cadastrado com sucesso.", "success");
    loadCourses();
  } catch (error) {
    setFormMessage(error.message, "error");
  }
});

elements.reloadButton.addEventListener("click", loadCourses);

loadCourses();
