document.getElementById("interest-form").addEventListener("submit", function(event) {
    event.preventDefault();
    
    const answers = {
        q1: document.querySelector('input[name="q1"]:checked')?.value,
        q2: document.querySelector('input[name="q2"]:checked')?.value,
        // Ambil jawaban dari pertanyaan lain
    };

    let recommendedCareer = "";
    let score = 0;

    // Tentukan kategori karir berdasarkan jawaban menggunakan backward chaining
    if (answers.q1 === "ya" && answers.q2 === "ya") {
        recommendedCareer = "Data Analyst/Data Scientist";
        score = 85;
    } else if (answers.q1 === "ya" && answers.q2 === "tidak") {
        recommendedCareer = "Cybersecurity Specialist";
        score = 75;
    } else {
        recommendedCareer = "Blockchain Developer";
        score = 70;
    }

    // Simpan hasil tes ke dalam localStorage
    const testResult = {
        career: recommendedCareer,
        score: score
    };

    // Ambil hasil tes yang ada dan tambahkan hasil baru
    const previousResults = JSON.parse(localStorage.getItem("testResults")) || [];
    previousResults.push(testResult);
    localStorage.setItem("testResults", JSON.stringify(previousResults));

    // Kirim hasil ke halaman hasil
    window.location.href = `result.html?career=${encodeURIComponent(recommendedCareer)}&score=${score}`;
});

function showResults() {
    const questionContainer = document.getElementById("question-container");
    questionContainer.style.display = "none";
    const resultContainer = document.getElementById("result-container");
    resultContainer.style.display = "block";

    // Tentukan kategori karir berdasarkan jawaban menggunakan backward chaining
    let recommendedCareer = "";
    let score = 0;

    if (userAnswers[0] === "ya" && userAnswers[1] === "ya") {
        recommendedCareer = "Data Analyst/Data Scientist";
        score = 85;
    } else if (userAnswers[0] === "ya" && userAnswers[1] === "tidak") {
        recommendedCareer = "Cybersecurity Specialist";
        score = 75;
    } else {
        recommendedCareer = "Blockchain Developer";
        score = 70;
    }

    // Menampilkan hasil
    document.getElementById("recommended-career").textContent = recommendedCareer;
    document.getElementById("score").textContent = `${score}%`;

    // Kirim data hasil tes ke PHP untuk disimpan ke database
    const formData = new FormData();
    formData.append('career', recommendedCareer);
    formData.append('score', score);

    // Kirim data ke PHP menggunakan fetch
    fetch('save_test_result.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Hasil tes berhasil disimpan!');
        } else {
            console.log('Gagal menyimpan hasil tes.');
        }
    })
    .catch(error => console.error('Error:', error));
}
