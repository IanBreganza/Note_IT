document.addEventListener('DOMContentLoaded', function () {
    const trashcans = document.querySelectorAll('.trashcan');
    const noteContainers = document.querySelectorAll('.note-container');

    // Clicky trashcan hover
    trashcans.forEach(function (trashcan) {
        trashcan.addEventListener('mouseover', function () {
            trashcan.src = 'assets/trash-hover.svg'; // hover
        });

        trashcan.addEventListener('mouseout', function () {
            trashcan.src = 'assets/trash-no-hover.svg'; // no-hover
        });
    });

    // Function to add a clicky fullscreen button
    noteContainers.forEach(function (noteContainer) {
        const fullscreenButton = document.createElement('button');
        fullscreenButton.textContent = 'Fullscreen';
        fullscreenButton.classList.add('fullscreen-btn');
        noteContainer.appendChild(fullscreenButton);

        fullscreenButton.addEventListener('click', function (event) {
            event.stopPropagation();
            noteContainer.classList.toggle('fullscreen-mode');
            fullscreenButton.textContent = noteContainer.classList.contains('fullscreen-mode') ? 'Exit Fullscreen' : 'Fullscreen';
        });

        // Para ma edit note body content
        noteContainer.addEventListener('click', function (event) {

            if (!event.target.classList.contains('trashcan') && !event.target.classList.contains('fullscreen-btn')) {
                const title = noteContainer.querySelector('.note-title h3');
                const content = noteContainer.querySelector('.note-content');

                title.setAttribute('contenteditable', true);
                content.setAttribute('contenteditable', true);

                //show fullscreen button
                fullscreenButton.style.display = 'block';

                title.addEventListener('blur', function () {
                    title.removeAttribute('contenteditable');
                });

                content.addEventListener('blur', function () {
                    content.removeAttribute('contenteditable');
                });
            }
        });
    });

    // Para mawala yung fullscreen button pag pinindot yung labas
    document.addEventListener('click', function (event) {

        noteContainers.forEach(function (noteContainer) {

            const fullscreenButton = noteContainer.querySelector('.fullscreen-btn');
            if (!noteContainer.contains(event.target) && fullscreenButton) {

                fullscreenButton.style.display = 'none';
                noteContainer.classList.remove('fullscreen-mode'); 
            }
        });
    });
});
