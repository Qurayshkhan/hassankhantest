import Sortable from 'sortablejs';
import { onBeforeUnmount, onMounted } from 'vue';

/** Keep the reactive item array in the same order as its rendered list. */
export function useSortableItems(items, container) {
    let sortable;

    onMounted(() => {
        if (!container.value) return;

        sortable = Sortable.create(container.value, {
            animation: 150,
            handle: '.item-drag-handle',
            draggable: '.sortable-item',
            onEnd({ oldIndex, newIndex }) {
                if (oldIndex == null || newIndex == null || oldIndex === newIndex) return;
                const [item] = items.value.splice(oldIndex, 1);
                items.value.splice(newIndex, 0, item);
            },
        });
    });

    onBeforeUnmount(() => sortable?.destroy());
}
