import signIn from './sign-in.json';
import createAccount from './create-account.json';
import resetPassword from './reset-password.json';
import verifyContact from './verify-contact.json';
import dashboard from './dashboard.json';
import landing from './landing.json';

/**
 * Every string the ported pages translate. One file per page with a language
 * toggle; the nested keys (pane_customer, pane_vendor, sections) drive
 * role and section switching rather than a straight text swap.
 *
 * @type {Record<string, Record<string, Record<string, mixed>>>}
 */
export const dictionaries = {
    'sign-in': signIn,
    'create-account': createAccount,
    'reset-password': resetPassword,
    'verify-contact': verifyContact,
    dashboard: dashboard,
    landing: landing,
};

/** @param {string} page */
export const dictionaryFor = (page) => dictionaries[page] ?? {};
