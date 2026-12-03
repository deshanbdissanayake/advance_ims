const Catalog = {
    getLocations() {
        return $.get('/api/catalog/locations');
    }
};
