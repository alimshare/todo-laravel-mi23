<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List Sederhana</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Gaya kustom untuk tugas yang sudah selesai */
        .completed {
            text-decoration: line-through;
            color: #9ca3af; /* gray-400 */
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-start justify-center pt-10">

    <div class="w-full max-w-lg bg-white shadow-xl rounded-lg p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2">Daftar Tugas (Todo List)</h1>

        <form action="/save" method="POST">
        <div class="flex mb-6 space-x-3">
                @csrf
                <input type="text" name="description" id="todo-input" placeholder="Tambahkan tugas baru..." class="flex-grow p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-700">
                <button id="add-todo-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 ease-in-out shadow-md">
                    Tambah
                </button>
            </div>
        </form>

        <ul id="todo-list" class="space-y-3">            
            @foreach ($data as $item)                    
            <li class="flex items-center justify-between p-4 bg-gray-50 rounded-lg shadow-sm hover:bg-gray-100 transition duration-150 ease-in-out">
                <span class="text-gray-800 flex-grow" style="{{ $item->status == "DONE" ? 'text-decoration:line-through' : '' }}">{{ $item->description }}</span>
                <div class="flex space-x-2">
                    <a href="/{{ $item->id }}/done" class="toggle-btn bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded-md text-sm transition duration-150">Selesai</a>
                    <a href="/{{ $item->id }}/delete" class="delete-btn bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-md text-sm transition duration-150">Hapus</a>
                </div>
            </li>
            @endforeach
        </ul>
    </div>

    {{-- <script>
        document.addEventListener('DOMContentLoaded', () => {
            const todoInput = document.getElementById('todo-input');
            const addTodoBtn = document.getElementById('add-todo-btn');
            const todoList = document.getElementById('todo-list');

            // Fungsi untuk membuat elemen tugas baru
            function createTodoItem(text, isCompleted = false) {
                const listItem = document.createElement('li');
                listItem.className = 'flex items-center justify-between p-4 bg-white rounded-lg shadow-sm hover:bg-gray-100 transition duration-150 ease-in-out border border-gray-200';
                
                const taskSpan = document.createElement('span');
                taskSpan.className = 'text-gray-800 flex-grow cursor-pointer';
                taskSpan.textContent = text;

                if (isCompleted) {
                    taskSpan.classList.add('completed');
                    listItem.classList.remove('bg-white');
                    listItem.classList.add('bg-green-50');
                }

                const actionsDiv = document.createElement('div');
                actionsDiv.className = 'flex space-x-2';

                const toggleBtn = document.createElement('button');
                toggleBtn.textContent = isCompleted ? 'Batal' : 'Selesai';
                toggleBtn.className = isCompleted ? 
                    'toggle-btn bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded-md text-sm transition duration-150' :
                    'toggle-btn bg-green-500 hover:bg-green-600 text-white py-1 px-3 rounded-md text-sm transition duration-150';

                const deleteBtn = document.createElement('button');
                deleteBtn.textContent = 'Hapus';
                deleteBtn.className = 'delete-btn bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-md text-sm transition duration-150';

                // Event Listener: Selesai/Batal
                toggleBtn.addEventListener('click', () => {
                    taskSpan.classList.toggle('completed');
                    
                    const isNowCompleted = taskSpan.classList.contains('completed');
                    toggleBtn.textContent = isNowCompleted ? 'Batal' : 'Selesai';
                    
                    // Update tampilan baris tugas
                    if (isNowCompleted) {
                        listItem.classList.remove('bg-white', 'hover:bg-gray-100');
                        listItem.classList.add('bg-green-50');
                        toggleBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                        toggleBtn.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
                    } else {
                        listItem.classList.remove('bg-green-50');
                        listItem.classList.add('bg-white', 'hover:bg-gray-100');
                        toggleBtn.classList.remove('bg-yellow-500', 'hover:bg-yellow-600');
                        toggleBtn.classList.add('bg-green-500', 'hover:bg-green-600');
                    }
                });

                // Event Listener: Hapus
                deleteBtn.addEventListener('click', () => {
                    listItem.remove();
                });
                
                // Event Listener: Toggle status saat mengklik teks tugas
                taskSpan.addEventListener('click', () => {
                     toggleBtn.click(); // Memicu klik pada tombol toggle
                });

                actionsDiv.appendChild(toggleBtn);
                actionsDiv.appendChild(deleteBtn);
                listItem.appendChild(taskSpan);
                listItem.appendChild(actionsDiv);

                return listItem;
            }

            // Fungsi untuk menambahkan tugas ke daftar
            function addTodo() {
                const text = todoInput.value.trim();
                if (text !== "") {
                    const newTodo = createTodoItem(text);
                    todoList.prepend(newTodo); // Tambahkan di atas
                    todoInput.value = ""; // Kosongkan input
                    todoInput.focus();
                }
            }

            // Event Listener: Tombol Tambah
            addTodoBtn.addEventListener('click', addTodo);

            // Event Listener: Tekan Enter di input
            todoInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    addTodo();
                }
            });
            
            // Inisialisasi: Tambahkan contoh tugas awal (yang ada di HTML) dengan fungsionalitas
            // const initialItem = todoList.querySelector('li');
            // if (initialItem) {
            //     // Hapus item contoh yang statis dan ganti dengan item dinamis
            //     // initialItem.remove(); 
            //     // todoList.appendChild(createTodoItem("Belajar Tailwind CSS"));
            // }
        });
    </script> --}}

</body>
</html>