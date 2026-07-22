// ==========================================
// PATIENT SEARCH
// ==========================================
const patientSearch = document.getElementById('patientSearch');
const patientResults = document.getElementById('patientResults');
const patientIdInput = document.getElementById('patient_id');
let patientTimeout;

if (patientSearch) {
    patientSearch.addEventListener('input', function() {
        clearTimeout(patientTimeout);
        const query = this.value.trim();
        
        if (query.length < 1) {
            patientResults.classList.remove('show');
            return;
        }
        
        patientResults.innerHTML = '<div class="search-item loading">Searching...</div>';
        patientResults.classList.add('show');
        
        patientTimeout = setTimeout(() => {
            fetch(`search.php?q=${encodeURIComponent(query)}&type=patient`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        let html = `<div class="search-count">Found ${data.length} patient(s)</div>`;
                        
                        data.forEach((p) => {
                            let dob = p.dob ? new Date(p.dob).toLocaleDateString('en-GB') : 'N/A';
                            
                            html += `
                                <div class="search-item patient-item" onclick="selectPatient('${p.id}', '${p.name}', '${p.phone}', '${p.gender}', '${dob}', '${p.address}')">
                                    <div class="patient-name">${p.name}</div>
                                    <div class="patient-details">
                                        <span>📱 ${p.phone}</span>
                                        <span>${p.gender || 'N/A'}</span>
                                        <span>${dob}</span>
                                    </div>
                                    <div class="patient-address">${p.address || 'No address'}</div>
                                </div>
                            `;
                        });
                        
                        patientResults.innerHTML = html;
                        patientResults.classList.add('show');
                    } else {
                        patientResults.innerHTML = `
                            <div class="search-item no-result">
                                No patient found
                                <div class="suggestion">Try different keywords</div>
                            </div>
                        `;
                        patientResults.classList.add('show');
                    }
                })
                .catch(() => {
                    patientResults.innerHTML = '<div class="search-item no-result">Error loading results</div>';
                    patientResults.classList.add('show');
                });
        }, 300);
    });
}

function selectPatient(id, name, phone, gender, dob, address) {
    patientIdInput.value = id;
    document.getElementById('patientName').textContent = name;
    document.getElementById('patientPhone').textContent = `📱 ${phone}`;
    document.getElementById('patientGender').textContent = `${gender || 'N/A'}`;
    document.getElementById('patientDob').textContent = `${dob}`;
    document.getElementById('patientAddress').textContent = `${address || 'No address'}`;
    document.getElementById('selectedPatient').style.display = 'flex';
    patientSearch.value = name;
    patientResults.classList.remove('show');
}

function clearPatient() {
    patientIdInput.value = '';
    document.getElementById('selectedPatient').style.display = 'none';
    patientSearch.value = '';
    patientSearch.focus();
    patientResults.classList.remove('show');
}

// ==========================================
// DOCTOR SEARCH
// ==========================================
const doctorSearch = document.getElementById('doctorSearch');
const doctorResults = document.getElementById('doctorResults');
const doctorIdInput = document.getElementById('doctor_id');
let doctorTimeout;

if (doctorSearch) {
    doctorSearch.addEventListener('input', function() {
        clearTimeout(doctorTimeout);
        const query = this.value.trim();
        
        if (query.length < 1) {
            doctorResults.classList.remove('show');
            return;
        }
        
        doctorResults.innerHTML = '<div class="search-item loading">Searching...</div>';
        doctorResults.classList.add('show');
        
        doctorTimeout = setTimeout(() => {
            fetch(`search.php?q=${encodeURIComponent(query)}&type=doctor`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        let html = `<div class="search-count">Found ${data.length} doctor(s)</div>`;
                        
                        data.forEach((d) => {
                            html += `
                                <div class="search-item doctor-item" onclick="selectDoctor('${d.id}', '${d.name}', '${d.specialization}', '${d.phone}', '${d.email}')">
                                    <div class="doctor-name">${d.name}</div>
                                    <div class="doctor-details">
                                        <span>🩺 ${d.specialization || 'N/A'}</span>
                                        <span>📱 ${d.phone || 'N/A'}</span>
                                    </div>
                                    <div class="doctor-email">${d.email || 'No email'}</div>
                                </div>
                            `;
                        });
                        
                        doctorResults.innerHTML = html;
                        doctorResults.classList.add('show');
                    } else {
                        doctorResults.innerHTML = `
                            <div class="search-item no-result">
                                No doctor found
                                <div class="suggestion">Try different keywords</div>
                            </div>
                        `;
                        doctorResults.classList.add('show');
                    }
                })
                .catch(() => {
                    doctorResults.innerHTML = '<div class="search-item no-result">Error loading results</div>';
                    doctorResults.classList.add('show');
                });
        }, 300);
    });
}

function selectDoctor(id, name, specialization, phone, email) {
    doctorIdInput.value = id;
    document.getElementById('doctorName').textContent = name;
    document.getElementById('doctorSpecialization').textContent = `🩺 ${specialization || 'N/A'}`;
    document.getElementById('doctorPhone').textContent = `📱 ${phone || 'N/A'}`;
    document.getElementById('doctorEmail').textContent = `📧 ${email || 'No email'}`;
    document.getElementById('selectedDoctor').style.display = 'flex';
    doctorSearch.value = name;
    doctorResults.classList.remove('show');
}

function clearDoctor() {
    doctorIdInput.value = '';
    document.getElementById('selectedDoctor').style.display = 'none';
    doctorSearch.value = '';
    doctorSearch.focus();
    doctorResults.classList.remove('show');
}

// Close results on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.search-container')) {
        if (patientResults) patientResults.classList.remove('show');
        if (doctorResults) doctorResults.classList.remove('show');
    }
});