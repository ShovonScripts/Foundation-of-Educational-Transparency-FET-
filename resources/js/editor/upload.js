/**
 * FET Editor — Image Upload Helper
 *
 * Uploads image files to the configured admin upload endpoint
 * and returns the stored URL.
 */

export async function uploadImageFile(file, uploadUrl) {
  const url = uploadUrl || '/admin/pages/upload-image';

  const form = new FormData();
  form.append('upload', file);

  const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const headers = { Accept: 'application/json' };
  if (token) headers['X-CSRF-TOKEN'] = token;

  const response = await fetch(url, {
    method: 'POST',
    headers,
    body: form,
  });

  let data = {};
  try {
    data = await response.json();
  } catch (e) {
    data = {};
  }

  if (!response.ok) {
    throw new Error(data.error || 'Image upload failed.');
  }

  return data;
}

/**
 * Expose globally so inline Alpine components (e.g. the editor image modal)
 * can reuse it without importing ES modules.
 */
if (typeof window !== 'undefined') {
  window.FETEditorUpload = { uploadImageFile };
}

export default uploadImageFile;
