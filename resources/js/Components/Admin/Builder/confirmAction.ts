import { t } from '@/Components/Admin/SoftwareStore/t';

/**
 * One question before an action that spends money, reaches a live server or cannot be taken back. The owner runs the
 * builder from a phone too, where one wrong tap was enough.
 */
export function confirmAction(english: string, arabic: string): boolean {
    return window.confirm(t(english, arabic));
}
