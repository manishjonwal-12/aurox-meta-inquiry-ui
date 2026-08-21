window.AuroxUploader = {
    onFiles(component, event) {
        Array.from(event.target.files || []).forEach((file) => {
            const item = { name: file.name, type: file.type, preview: null };
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    item.preview = e.target.result;
                    component.pending = [...component.pending];
                };
                reader.readAsDataURL(file);
            }
            component.pending.push(item);
        });
        event.target.value = '';
    },

    removePending(component, index) {
        component.pending.splice(index, 1);
    },
};
