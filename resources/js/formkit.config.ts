import { defaultConfig } from '@formkit/vue';

// Tailwind classes that make FormKit inputs match the starter kit.
const dashboardClasses: Record<string, string> = {
    outer: 'mb-4',
    label: 'mb-1.5 block text-sm font-medium',
    input: 'w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring',
    help: 'mt-1 text-xs text-muted-foreground',
    messages: 'mt-1',
    message: 'text-sm text-red-600 dark:text-red-400',
};

const submitClasses =
    'inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50';

export default defaultConfig({
    config: {
        rootClasses(section: string, node) {
            if (node.props.type === 'submit') {
                return section === 'input' ? { [submitClasses]: true } : {};
            }

            return dashboardClasses[section] ? { [dashboardClasses[section]]: true } : {};
        },
    },
});
