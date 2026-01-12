// Function to add a log with the current date and time
function addLog(message) {
    const now = new Date();
    
    // Format date and time
    const year = now.getFullYear();
    const month = (now.getMonth() + 1).toString().padStart(2, '0');
    const day = now.getDate().toString().padStart(2, '0');
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const seconds = now.getSeconds().toString().padStart(2, '0');
    
    // Construct the log entry
    const logEntry = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}: ${message}`;

    // Create a new list item
    const logItem = document.createElement('li');
    logItem.textContent = logEntry;

    // Append the log item to the log list
    const logList = document.getElementById('logList');
    logList.appendChild(logItem);

    // Scroll to the bottom of the log container
    const logContainer = document.getElementById('logContainer');
    logContainer.scrollTop = logContainer.scrollHeight;
}

// Function to auto-log when the page loads
window.onload = function() {
    addLog("      You are logged successfully.");
};
