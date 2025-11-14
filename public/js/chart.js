document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('myChart').getContext('2d');

    // Fetch gender distribution data from the API
    fetch('/api/gender-distribution')
        .then(response => response.json())
        .then(data => {
            const genderData = {
                labels: ['Male', 'Female'],
                datasets: [{
                    label: 'Gender Distribution',
                    data: [data.male, data.female],
                    backgroundColor: ['#3e95cd', '#ff4c4c'],
                    borderWidth: 1
                }]
            };

            // Create the chart
            new Chart(ctx, {
                type: 'pie', // You can use 'bar', 'line', etc.
                data: genderData,
            });
        })
        .catch(error => console.error('Error fetching gender data:', error));
});
