<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<header>
    <h1> Server 1 Input Field HOTEL SYSTEM</h1>
</header>

<body>
    <div>
        <form action="create.php" method="POST">
            <div>
                <label for="customer_name">Customer Name: </label>
                <input type="text" id="customer_name" name="customer_name" placeholder="Customer Name">
            </div>
            <br>
            <div>
                <label for="checkin">Check in: </label>
                <input type="datetime-local" id="checkin" name="checkin" placeholder="Check in">
            </div>
            <br>
            <div>
                <label for="checkout">Check out: </label>
                <input type="datetime-local" id="checkout" name="checkout" placeholder="Check Out">
            </div>
            <br>
            <div>
                <label for="employee_id">Employee Name: </label>
                <select name="employee_id" id="employee_id" onchange="updateEmployeeName()">
                    <option disabled selected value="">---- Select Value ----- </option>
                </select>
                <input hidden type="text" id="employee_name_text" name="employee_name_text" value="">
            </div>
            <br>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
<footer>

</footer>

</html>

<script>

    function updateEmployeeName() {
        const select = document.getElementById('employee_id');
        const selectedOption = select.options[select.selectedIndex];
        const hiddenInput = document.getElementById('employee_name_text');

        hiddenInput.value = selectedOption.text;
    }

    // Fetch and populate dropdown
    fetch('http://192.168.50.223/server1/load_emp_data/load_emp_data.php') // API URL or ENDPOINT
        .then(response => { // MAKUHA NIMO DRIA EITHER STATUS SA API IF SUCCESS OR ERROR
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                populateDropdown(data.data);
            } else {
                console.error('Failed to load employees:', data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Show error in dropdown
            const select = document.getElementById('employee_id');
            select.innerHTML = '<option disabled selected value="">Error loading employees</option>';
        });

    function populateDropdown(employees) {
        const select = document.getElementById('employee_id');

        // Clear existing options (keep only the default one if needed)
        select.innerHTML = '';

        // Add default option
        const defaultOption = document.createElement('option');
        defaultOption.disabled = true;
        defaultOption.selected = true;
        defaultOption.value = '';
        defaultOption.textContent = '---- Select Employee ----- ';
        select.appendChild(defaultOption);

        // Add employee options
        employees.forEach(emp => {
            const option = document.createElement('option');
            option.value = emp.id;
            option.textContent = emp.empsys_name;
            select.appendChild(option);
        });
    }

    function updateEmployeeName() {
        const select = document.getElementById('employee_id');
        const selectedOption = select.options[select.selectedIndex];
        const hiddenInput = document.getElementById('employee_name_text');

        // Get the text of the selected option
        hiddenInput.value = selectedOption.textContent;

        console.log('Selected ID:', select.value);
        console.log('Selected Name:', selectedOption.textContent);
    }



</script>