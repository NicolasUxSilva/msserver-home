interface ImportMetaEnv {
  readonly PUBLIC_GTM_ID?: string;
  readonly PUBLIC_NOINDEX?: string;
  /** "false" tira o agente do Leadster do build (src/config/site.ts). */
  readonly PUBLIC_LEADSTER?: string;
}

interface ImportMeta {
  readonly env: ImportMetaEnv;
}
