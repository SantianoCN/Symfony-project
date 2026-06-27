function showInputs(element) {
    element.style.display = 'block';
}

function hideInputs(element) {
    element.style.display = 'none';
}

async function deleteBtnHandler() {
    const userProfileElement = document.querySelector('.user-profile');
    let userId = userProfileElement.dataset.userId;
    if (!userId) {
        alert('Error: user id not found');
        return;
    }
    try {
        const response = await fetch('/profile/' + userId + '/delete', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        if (response.ok) {
            window.location.href = '/signup';
        } else {
            const data = await response.json();
            alert('Error: ' + (data.message || 'Failed to delete user'));
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const isEditMode = false;
    const elements = document.querySelectorAll('[class$="__input"]');
    elements.forEach(element => {
        hideInputs(element);
    });

    const backBtn = document.querySelector('.btn-back');
    const editBtn = document.querySelector('.btn-edit');
    const deleteBtn = document.querySelector('.btn-delete');
    const avatarLabel = document.querySelector('.label-avatar');
    const avatarInput = document.querySelector('.info-item_avatar__input');

    deleteBtn.style.display = 'none';
    deleteBtn.addEventListener('click', deleteBtnHandler);

    editBtn.addEventListener('click', () => {
        if (this.isEditMode) {
            this.isEditMode = false;
            avatarLabel.style.display = 'none';
            avatarInput.style.display = 'none';
            deleteBtn.style.display = 'none';
            elements.forEach(element => {
                const hisLabel = document.querySelector('.' + element.className.replace('__input', '__p'));
                hisLabel.style.display = 'block';
                hideInputs(element);
            });
            backBtn.style.display = 'block'
            editBtn.style.flex = '1';
            editBtn.innerHTML = `Edit profile`;
            editBtn.classList.remove('apply');
        }
        else {
            this.isEditMode = true;
            avatarLabel.style.display = 'block';
            avatarInput.style.display = 'block';
            deleteBtn.style.display = 'block';
            elements.forEach(element => {
                if (!element.className.includes('avatar')) {
                    const hisLabel = document.querySelector('.' + element.className.replace('__input', '__p'));
                    element.value = hisLabel.innerHTML;
                    hisLabel.style.display = 'none';
                }
                showInputs(element);
            });
            backBtn.style.display = 'none'
            editBtn.style.flex = '1';
            editBtn.innerHTML = `Save changes`;
            editBtn.classList.add('apply');
        }
    });
});