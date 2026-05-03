// composables/useFoto.js
export const useFoto = () => {
  const getFotoUrl = (fotoPath) => {
    if (!fotoPath || fotoPath === 'null' || fotoPath === '') return null
    if (fotoPath.startsWith('http')) return fotoPath
    if (fotoPath.startsWith('/')) return `http://localhost:8000${fotoPath}`
    return `http://localhost:8000/${fotoPath}`
  }

  return { getFotoUrl }
}