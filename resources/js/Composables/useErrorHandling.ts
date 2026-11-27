import { ErrorInterface } from '@/Types/App/Interfaces/ErrorInterface';
import { toast } from 'vue3-toastify';

const defaultFormError: string =
    'There are some errors on the form. Please check and try again.';

/*
 * An error the form has no field for (the page expired, too many attempts)
 * arrives under `email`; any other is shown next to its own field.
 */
export function displayFormErrors(errors: ErrorInterface): void {
    const formError: string | string[] | undefined = errors.email;

    const message: string = Array.isArray(formError)
        ? formError[0]
        : (formError ?? defaultFormError);

    toast.error(message);
}

export function displayErrors(errors: ErrorInterface): void {
    if (errors === undefined) return;

    const errorsToDisplay: (string | string[])[] = Object.values(errors);

    if (errorsToDisplay.length === 0) {
        return;
    }

    const firstError: string | string[] = errorsToDisplay[0];

    const message: string = Array.isArray(firstError)
        ? firstError[0]
        : firstError;

    toast.error(message);
}

const pendingClears: WeakMap<object, number> = new WeakMap<object, number>();

/*
 * The errors of a form go away after four seconds. A form sent again before
 * then starts the count again, so its new errors keep their full four seconds.
 */
export function clearErrorsLater(form: { clearErrors: () => unknown }): void {
    const pending: number | undefined = pendingClears.get(form);

    if (pending !== undefined) {
        window.clearTimeout(pending);
    }

    pendingClears.set(
        form,
        window.setTimeout((): void => {
            pendingClears.delete(form);
            form.clearErrors();
        }, 4000),
    );
}
