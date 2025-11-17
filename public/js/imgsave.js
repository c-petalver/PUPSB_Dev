// Save chart as an image (e.g., PNG)
function saveChartAsImage() {
    const canvas = document.getElementById('myChart');
    const imageUrl = canvas.toDataURL('image/png');  // Generate image data URL

    // Create a temporary link to trigger the download
    const link = document.createElement('a');
    link.href = imageUrl;
    link.download = 'gender_distribution_chart.png';  // Set the file name
    link.click();  // Trigger download
}
