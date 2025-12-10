/**
 * Scripts da Landing Page
 * MasterClass Studio
 */

document.addEventListener('DOMContentLoaded', async () => {
    await loadCourses();
    setupLeadForm();
});

async function loadCourses() {
    const container = document.getElementById('cursosContainer');
    
    try {
        const response = await api.courses.list();
        
        if (response.success && response.data.length > 0) {
            container.innerHTML = response.data.map(curso => `
                <div class="curso-card">
                    <div class="curso-image">📚</div>
                    <div class="curso-content">
                        <div class="curso-category">${curso.category}</div>
                        <h3 class="curso-title">${curso.title}</h3>
                        <p class="curso-instructor">Por ${curso.instructor_name}</p>
                        <div class="curso-price">${formatCurrency(curso.price)}</div>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p class="loading">Nenhum curso disponível no momento</p>';
        }
    } catch (error) {
        console.error('Erro ao carregar cursos:', error);
        container.innerHTML = '<p class="loading">Erro ao carregar cursos. Tente novamente mais tarde.</p>';
    }
}

function setupLeadForm() {
    const form = document.getElementById('leadForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('leadName').value;
        const email = document.getElementById('leadEmail').value;
        const interest = document.getElementById('leadInterest').value;

        if (!name || !email || !interest) {
            showNotification('Preencha todos os campos', 'error');
            return;
        }

        try {
            const response = await api.leads.capture(name, email, interest);
            
            if (response.success) {
                showNotification('Inscrição realizada com sucesso!', 'success');
                form.reset();
            } else {
                showNotification(response.message || 'Erro ao inscrever-se', 'error');
            }
        } catch (error) {
            showNotification('Erro ao inscrever-se. Tente novamente.', 'error');
        }
    });
}
